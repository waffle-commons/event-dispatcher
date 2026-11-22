<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Dispatcher;

use PHPUnit\Framework\Attributes\CoversClass;
use Psr\EventDispatcher\ListenerProviderInterface;
use Waffle\Commons\EventDispatcher\Dispatcher\EventDispatcher;
use Waffle\Commons\EventDispatcher\Exception\InvalidListenerException;
use WaffleTests\Commons\EventDispatcher\AbstractTestCase;

/**
 * PSR-14 types listeners in a docblock only, so the dispatcher narrows each
 * value a foreign provider returns and rejects one that is not callable.
 */
#[CoversClass(EventDispatcher::class)]
#[CoversClass(InvalidListenerException::class)]
final class EventDispatcherProviderNarrowingTest extends AbstractTestCase
{
    public function testNonCallableListenerFromAForeignProviderIsRejected(): void
    {
        $provider = static::createStub(ListenerProviderInterface::class);
        $provider->method('getListenersForEvent')->willReturn(['not a listener']);

        $this->expectException(InvalidListenerException::class);
        $this->expectExceptionMessage('returned a string listener for stdClass, which is not callable');

        new EventDispatcher($provider)->dispatch(new \stdClass());
    }
}
