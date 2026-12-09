<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Class-level AsEventListener without an event: `__invoke` is the handler and its
 * type hint names the event, although another public method is declared first.
 */
#[AsEventListener]
final readonly class InvokableClassListener
{
    public function helper(): string
    {
        return 'helper';
    }

    public function __invoke(TestStoppableEvent $event): string
    {
        return 'invoke';
    }
}
