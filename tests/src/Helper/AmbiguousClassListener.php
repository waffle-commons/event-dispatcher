<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Class-level AsEventListener with two public candidate handlers and no `method`.
 */
#[AsEventListener(event: TestStoppableEvent::class)]
final readonly class AmbiguousClassListener
{
    public function one(): void {}

    public function two(): void {}
}
