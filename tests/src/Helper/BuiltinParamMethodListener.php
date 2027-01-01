<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Method-level AsEventListener with `event = null` on a method whose first
 * parameter is a builtin type: registration is rejected.
 */
final readonly class BuiltinParamMethodListener
{
    #[AsEventListener]
    public function handle(string $event): void {}
}
