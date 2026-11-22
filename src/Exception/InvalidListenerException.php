<?php

declare(strict_types=1);

namespace Waffle\Commons\EventDispatcher\Exception;

/**
 * Thrown at registration when an #[AsEventListener] cannot be resolved to one
 * handler method and one event type: the provider refuses it rather than storing
 * a listener that would never fire.
 */
final class InvalidListenerException extends \LogicException {}
