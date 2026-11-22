<?php

declare(strict_types=1);

namespace Waffle\Commons\EventDispatcher\Exception;

/**
 * Thrown when a listener is unusable: at registration, an #[AsEventListener] that
 * resolves to no single handler method and event type (the provider refuses it
 * rather than storing a listener that would never fire); at dispatch, a provider
 * that returns a value that is not callable.
 */
final class InvalidListenerException extends \LogicException {}
