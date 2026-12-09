<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Method-level AsEventListener with `event = null` on a method that has no
 * parameter: no event can be inferred, so registration is rejected.
 */
final readonly class NoParamMethodListener
{
    #[AsEventListener]
    public function handle(): void {}
}
