<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Class-level AsEventListener with `event = null` on a handler without a
 * parameter: no event can be inferred, so registration is rejected.
 */
#[AsEventListener]
final readonly class NullEventClassListener
{
    public function handle(): void {}
}
