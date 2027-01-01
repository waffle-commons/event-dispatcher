<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Psr\EventDispatcher\StoppableEventInterface;
use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;

/**
 * Method-level AsEventListener whose type hint is an interface the event implements.
 */
final readonly class InterfaceHintedListener
{
    #[AsEventListener]
    public function handle(StoppableEventInterface $event): string
    {
        return 'interface';
    }
}
