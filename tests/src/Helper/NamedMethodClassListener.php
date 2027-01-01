<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Class-level AsEventListener naming its handler explicitly.
 */
#[AsEventListener(event: TestStoppableEvent::class, method: 'onEvent')]
final readonly class NamedMethodClassListener
{
    public function first(): string
    {
        return 'first';
    }

    public function onEvent(): string
    {
        return 'named';
    }
}
