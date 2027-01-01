<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Method-level AsEventListener whose type hint is a union: no single event class.
 */
final readonly class UnionTypeListener
{
    #[AsEventListener]
    public function handle(TestStoppableEvent|\stdClass $event): void {}
}
