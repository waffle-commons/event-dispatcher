<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher\Provider;

use PHPUnit\Framework\Attributes\CoversClass;
use Waffle\Commons\EventDispatcher\Attribute\AsEventListener;
use Waffle\Commons\EventDispatcher\Provider\ListenerProvider;
use WaffleTests\Commons\EventDispatcher\AbstractTestCase;
use WaffleTests\Commons\EventDispatcher\Helper\ConstructorFirstListener;
use WaffleTests\Commons\EventDispatcher\Helper\TestStoppableEvent;

/**
 * Registration edge cases. The listeners an attribute cannot resolve are
 * rejected; see ListenerProviderResolutionTest.
 */
#[CoversClass(ListenerProvider::class)]
#[CoversClass(AsEventListener::class)]
final class ListenerProviderEdgeCasesTest extends AbstractTestCase
{
    /**
     * The constructor is never a handler candidate: a class-level attribute
     * binds the class's only other public method (`handle`).
     */
    public function testRegisterSkipsConstructorWhenBindingClassLevelAttribute(): void
    {
        $provider = new ListenerProvider();
        $provider->register(new ConstructorFirstListener());

        /** @var callable[] $listeners */
        $listeners = iterator_to_array($provider->getListenersForEvent(new TestStoppableEvent()));

        static::assertCount(1, $listeners);
    }
}
