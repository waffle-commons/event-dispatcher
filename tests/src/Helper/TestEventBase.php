<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Helper;

use Waffle\Commons\EventDispatcher\Event\AbstractStoppableEvent;

/**
 * A non-final event base, to give a child event a parent class.
 */
class TestEventBase extends AbstractStoppableEvent {}
