<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Class-level AsEventListener naming a static method, which is not a handler.
 */
#[AsEventListener(event: TestStoppableEvent::class, method: 'handle')]
final readonly class StaticMethodClassListener
{
    public static function handle(): void {}
}
