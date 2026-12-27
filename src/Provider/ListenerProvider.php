<?php

declare(strict_types=1);

namespace Waffle\Commons\EventDispatcher\Provider;

use IgorPhp\IgorBundle\Attribute\WorkerSafe;
use Psr\EventDispatcher\ListenerProviderInterface;
use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;
use Waffle\Commons\EventDispatcher\Exception\InvalidListenerException;

/**
 * Listener registration is a BOOT-TIME-ONLY operation: the provider is wired once
 * during kernel assembly and the listener map is never mutated while serving a
 * request, so the shared instance is safe across FrankenPHP worker iterations.
 */
final class ListenerProvider implements ListenerProviderInterface
{
    /**
     * @var array<string, list<array{0: int, 1: callable}>>
     */
    #[WorkerSafe(reason: 'boot-time listener registry; never mutated while serving a request')]
    private array $listeners = [];

    /**
     * Registers a listener for a given event.
     *
     * @param string $eventClass The fully qualified class name of the event.
     * @param callable $listener The callable to invoke when the event is dispatched.
     * @param int $priority Higher runs first, among the listeners registered under the same `$eventClass`. The
     *        listeners of the event's own class run before those of its parents, then of its interfaces, whatever
     *        their priority ({@see self::getListenersForEvent()}).
     */
    public function addListener(string $eventClass, callable $listener, int $priority = 0): void
    {
        if (!array_key_exists($eventClass, $this->listeners)) {
            $this->listeners[$eventClass] = [];
        }

        $this->listeners[$eventClass][] = [$priority, $listener];
        usort($this->listeners[$eventClass], static fn(array $a, array $b): int => $b[0] <=> $a[0]);
    }

    /**
     * Registers a listener from an object that may have #[AsEventListener] attributes.
     *
     * @throws InvalidListenerException When an attribute resolves to no single handler or event type.
     */
    public function register(object $listener): void
    {
        $reflection = new \ReflectionObject($listener);

        foreach ($reflection->getAttributes(AsEventListener::class) as $attribute) {
            $instance = $attribute->newInstance();
            $method = $this->resolveClassHandler($reflection, $instance);
            $this->bind($listener, $method, $instance);
        }

        foreach ($reflection->getMethods() as $method) {
            foreach ($method->getAttributes(AsEventListener::class) as $attribute) {
                $this->bind($listener, $method, $attribute->newInstance());
            }
        }
    }

    /**
     * Gets all listeners for the given event: the event's class first, then its parents, then
     * its interfaces. A native `array` return narrows PSR-14's `iterable` (the class is final).
     *
     * @return list<callable>
     */
    #[\Override]
    // POLICY-05 / inherent, as in EventDispatcher::dispatch(): psr/event-dispatcher 1.0.0 declares
    // `@return iterable[callable]`, which Mago 1.61 reads as an indexed-access type that no return type
    // satisfies, `list<callable>` included, so this scoped ignore stays.
    // @mago-ignore analysis:incompatible-return-type
    public function getListenersForEvent(object $event): array
    {
        $classes = [$event::class];
        $parent = get_parent_class($event);
        while ($parent !== false) {
            $classes[] = $parent;
            $parent = get_parent_class($parent);
        }

        foreach (class_implements($event) as $interface) {
            $classes[] = $interface;
        }

        $listeners = [];
        foreach ($classes as $eventClass) {
            foreach ($this->listeners[$eventClass] ?? [] as $listenerPair) {
                $listeners[] = $listenerPair[1];
            }
        }

        return $listeners;
    }

    /**
     * Adds the handler `$method` of `$listener` under the attribute's event, or
     * under the event its first parameter type names.
     *
     * @throws InvalidListenerException
     */
    private function bind(object $listener, \ReflectionMethod $method, AsEventListener $attribute): void
    {
        $eventClass = $attribute->event ?? $this->resolveEventFromTypeHint($listener, $method);

        /** @var callable $callable */
        $callable = [$listener, $method->getName()];
        $this->addListener($eventClass, $callable, $attribute->priority);
    }

    /**
     * Picks the handler of a class-level attribute: the named method, else
     * `__invoke`, else the only public instance method.
     *
     * @throws InvalidListenerException
     */
    private function resolveClassHandler(\ReflectionObject $reflection, AsEventListener $attribute): \ReflectionMethod
    {
        $name = $attribute->method ?? ($reflection->hasMethod('__invoke') ? '__invoke' : null);

        if ($name !== null) {
            if (!$reflection->hasMethod($name)) {
                throw new InvalidListenerException(sprintf(
                    'Listener %s names the handler method "%s", which it does not declare.',
                    $reflection->getName(),
                    $name,
                ));
            }

            $method = $reflection->getMethod($name);
            if (!$method->isPublic() || $method->isStatic()) {
                throw new InvalidListenerException(sprintf(
                    'Listener %s handler "%s" must be a public instance method.',
                    $reflection->getName(),
                    $name,
                ));
            }

            return $method;
        }

        $candidates = array_values(array_filter(
            $reflection->getMethods(\ReflectionMethod::IS_PUBLIC),
            static fn(\ReflectionMethod $method): bool => !$method->isStatic()
            && !str_starts_with($method->getName(), '__'),
        ));

        if (count($candidates) !== 1) {
            throw new InvalidListenerException(sprintf(
                'Listener %s has a class-level #[AsEventListener] without "method" and no __invoke: '
                . 'it must declare exactly one public method, %d found.',
                $reflection->getName(),
                count($candidates),
            ));
        }

        return $candidates[0];
    }

    /**
     * Resolves the event class or interface from the method's first parameter type.
     *
     * @throws InvalidListenerException When that type is missing, builtin, a union or an intersection.
     */
    private function resolveEventFromTypeHint(object $listener, \ReflectionMethod $method): string
    {
        $type = ($method->getParameters()[0] ?? null)?->getType();

        if (!$type instanceof \ReflectionNamedType || $type->isBuiltin()) {
            throw new InvalidListenerException(sprintf(
                'Listener %s::%s() has no event in #[AsEventListener] and its first parameter does not name '
                . 'one event class or interface.',
                $listener::class,
                $method->getName(),
            ));
        }

        return $type->getName();
    }
}
