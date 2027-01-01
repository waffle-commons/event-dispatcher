<?php

declare(strict_types=1);

namespace Waffle\Commons\EventDispatcher\Dispatcher;

use Psr\EventDispatcher\ListenerProviderInterface;
use Psr\EventDispatcher\StoppableEventInterface;
use Waffle\Commons\Contracts\EventDispatcher\EventDispatcherInterface;
use Waffle\Commons\EventDispatcher\Exception\InvalidListenerException;

final readonly class EventDispatcher implements EventDispatcherInterface
{
    public function __construct(
        private ListenerProviderInterface $listenerProvider,
    ) {}

    /**
     * {@inheritdoc}
     *
     * @throws InvalidListenerException When the provider yields a value that is not callable.
     */
    #[\Override]
    public function dispatch(object $event): object
    {
        // POLICY-05 / inherent: psr/event-dispatcher 1.0.0 declares `@return iterable[callable]`,
        // which Mago reads as `iterable<mixed,mixed>[(callable…)]` and reports as not iterable.
        // Measured against Mago 1.59, then 1.61: a typed `@var`, an `is_iterable()` guard, a `Traversable`
        // ternary and an `(array)` cast are all rejected, so this scoped ignore stays. Each
        // element is then narrowed natively below, which removed the `invalid-callable` ignore.
        // @mago-ignore analysis:invalid-iterator,mixed-assignment
        foreach ($this->listenerProvider->getListenersForEvent($event) as $listener) {
            // PSR-14: the check comes BEFORE each listener, so an event stopped before it is dispatched
            // reaches no listener at all.
            if ($event instanceof StoppableEventInterface && $event->isPropagationStopped()) {
                break;
            }

            if (!is_callable($listener)) {
                throw new InvalidListenerException(sprintf(
                    'The listener provider %s returned a %s listener for %s, which is not callable.',
                    $this->listenerProvider::class,
                    get_debug_type($listener),
                    $event::class,
                ));
            }

            $listener($event);
        }

        return $event;
    }
}
