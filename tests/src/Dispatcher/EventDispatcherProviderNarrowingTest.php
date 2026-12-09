<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Dispatcher;

use PHPUnit\Framework\Attributes\CoversClass;
use Psr\EventDispatcher\ListenerProviderInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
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

        try {
            new EventDispatcher($provider)->dispatch(new \stdClass());
            static::fail('The non-callable listener was not rejected.');
        } catch (InvalidListenerException $rejected) {
            static::assertStringContainsString(
                'returned a string listener for stdClass, which is not callable',
                $rejected->getMessage(),
            );
            static::assertInstanceOf(WaffleExceptionInterface::class, $rejected);
        }
    }
}
