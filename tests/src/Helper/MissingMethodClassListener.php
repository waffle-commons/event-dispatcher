<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Class-level AsEventListener naming a handler the class does not declare.
 */
#[AsEventListener(event: TestStoppableEvent::class, method: 'missing')]
final readonly class MissingMethodClassListener
{
    public function handle(): void {}
}
