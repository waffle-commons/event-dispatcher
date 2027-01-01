<?php

declare(strict_types=1);

namespace Waffle\Commons\EventDispatcher\Attribute;

use Attribute;

/**
 * Marks a listener. On a method, that method is the handler. On a class, the
 * handler is `$method` when given, else `__invoke`, else the class's only public
 * instance method. Without `$event`, the handler's first parameter type names
 * the event (a class or an interface). `$priority` orders the listeners of one
 * event type, higher first.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final readonly class AsEventListener
{
    public function __construct(
        public ?string $event = null,
        public int $priority = 0,
        public ?string $method = null,
    ) {}
}
