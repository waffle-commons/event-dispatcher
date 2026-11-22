<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Provider;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\EventDispatcher\StoppableEventInterface;
use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;
use Waffle\Commons\EventDispatcher\Event\AbstractStoppableEvent;
use Waffle\Commons\EventDispatcher\Exception\InvalidListenerException;
use Waffle\Commons\EventDispatcher\Provider\ListenerProvider;
use WaffleTests\Commons\EventDispatcher\AbstractTestCase;
use WaffleTests\Commons\EventDispatcher\Helper\AmbiguousClassListener;
use WaffleTests\Commons\EventDispatcher\Helper\BuiltinParamMethodListener;
use WaffleTests\Commons\EventDispatcher\Helper\InterfaceHintedListener;
use WaffleTests\Commons\EventDispatcher\Helper\InvokableClassListener;
use WaffleTests\Commons\EventDispatcher\Helper\MissingMethodClassListener;
use WaffleTests\Commons\EventDispatcher\Helper\NamedMethodClassListener;
use WaffleTests\Commons\EventDispatcher\Helper\NoParamMethodListener;
use WaffleTests\Commons\EventDispatcher\Helper\NullEventClassListener;
use WaffleTests\Commons\EventDispatcher\Helper\StaticMethodClassListener;
use WaffleTests\Commons\EventDispatcher\Helper\TestEventBase;
use WaffleTests\Commons\EventDispatcher\Helper\TestEventChild;
use WaffleTests\Commons\EventDispatcher\Helper\TestStoppableEvent;
use WaffleTests\Commons\EventDispatcher\Helper\UnionTypeListener;

/**
 * Listener resolution: interface-keyed listeners (PSR-14 type compatibility),
 * explicit class-level handlers, and fail-closed registration.
 */
#[CoversClass(ListenerProvider::class)]
#[CoversClass(AsEventListener::class)]
#[CoversClass(InvalidListenerException::class)]
final class ListenerProviderResolutionTest extends AbstractTestCase
{
    public function testListenerRegisteredOnAnInterfaceFires(): void
    {
        $provider = new ListenerProvider();
        $provider->addListener(StoppableEventInterface::class, static fn(): string => 'interface');

        static::assertSame(['interface'], $this->invokeAll($provider, new TestStoppableEvent()));
    }

    public function testListenersAreOrderedClassThenParentsThenInterfaces(): void
    {
        $provider = new ListenerProvider();
        $provider->addListener(StoppableEventInterface::class, static fn(): string => 'interface', priority: 100);
        $provider->addListener(AbstractStoppableEvent::class, static fn(): string => 'grandparent');
        $provider->addListener(TestEventBase::class, static fn(): string => 'parent');
        $provider->addListener(TestEventChild::class, static fn(): string => 'class');

        static::assertSame(
            ['class', 'parent', 'grandparent', 'interface'],
            $this->invokeAll($provider, new TestEventChild()),
        );
    }

    public function testMethodTypeHintedOnAnInterfaceFires(): void
    {
        $provider = new ListenerProvider();
        $provider->register(new InterfaceHintedListener());

        static::assertSame(['interface'], $this->invokeAll($provider, new TestStoppableEvent()));
    }

    public function testClassLevelAttributeUsesTheNamedMethod(): void
    {
        $provider = new ListenerProvider();
        $provider->register(new NamedMethodClassListener());

        static::assertSame(['named'], $this->invokeAll($provider, new TestStoppableEvent()));
    }

    public function testClassLevelAttributePrefersInvokeAndInfersItsEvent(): void
    {
        $provider = new ListenerProvider();
        $provider->register(new InvokableClassListener());

        static::assertSame(['invoke'], $this->invokeAll($provider, new TestStoppableEvent()));
    }

    public function testAsEventListenerMethodDefaultsToNull(): void
    {
        static::assertNull(new AsEventListener()->method);
        static::assertSame('run', new AsEventListener(method: 'run')->method);
    }

    /**
     * @return iterable<string, array{object, string}>
     */
    public static function unresolvableListeners(): iterable
    {
        yield 'class level, no event, handler without parameter' => [new NullEventClassListener(), 'handle'];
        yield 'class level, two candidate handlers' => [new AmbiguousClassListener(), 'one public method'];
        yield 'class level, named method missing' => [new MissingMethodClassListener(), 'missing'];
        yield 'class level, named method static' => [new StaticMethodClassListener(), 'handle'];
        yield 'method level, no parameter' => [new NoParamMethodListener(), 'handle'];
        yield 'method level, builtin parameter' => [new BuiltinParamMethodListener(), 'handle'];
        yield 'method level, union parameter' => [new UnionTypeListener(), 'handle'];
    }

    #[DataProvider('unresolvableListeners')]
    public function testUnresolvableListenerIsRejected(object $listener, string $messagePart): void
    {
        $provider = new ListenerProvider();

        try {
            $provider->register($listener);
            static::fail('An unresolvable #[AsEventListener] must be rejected.');
        } catch (InvalidListenerException $exception) {
            static::assertStringContainsString($listener::class, $exception->getMessage());
            static::assertStringContainsString($messagePart, $exception->getMessage());
        }

        static::assertSame([], $this->invokeAll($provider, new TestStoppableEvent()));
    }

    /**
     * @return list<string>
     */
    private function invokeAll(ListenerProvider $provider, object $event): array
    {
        $results = [];
        foreach ($provider->getListenersForEvent($event) as $listener) {
            static::assertIsCallable($listener);
            $result = $listener($event);
            static::assertIsString($result);
            $results[] = $result;
        }

        return $results;
    }
}
