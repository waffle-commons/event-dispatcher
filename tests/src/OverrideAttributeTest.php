<?php

declare(strict_types=1);

namespace WaffleTests\Commons\EventDispatcher;

use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * M-console-ops-03: every method that implements an interface method or
 * overrides a parent method carries `#[\Override]` (AGENTS.md section 1), so
 * renaming the parent method fails loudly instead of leaving a dead method.
 */
#[CoversNothing]
final class OverrideAttributeTest extends AbstractTestCase
{
    private const string NAMESPACE_PREFIX = 'Waffle\\Commons\\EventDispatcher\\';

    public function testEveryOverridingMethodCarriesTheOverrideAttribute(): void
    {
        $checked = [];
        $missing = [];

        foreach ($this->sourceClasses() as $class) {
            foreach ($class->getMethods() as $method) {
                if ($method->getDeclaringClass()->getName() !== $class->getName()) {
                    continue;
                }

                if (!$this->overridesAParent($class, $method->getName())) {
                    continue;
                }

                $checked[] = $class->getName() . '::' . $method->getName();
                if ($method->getAttributes(\Override::class) === []) {
                    $missing[] = $class->getName() . '::' . $method->getName();
                }
            }
        }

        static::assertContains(
            'Waffle\\Commons\\EventDispatcher\\Event\\AbstractStoppableEvent::isPropagationStopped',
            $checked,
        );
        static::assertSame([], $missing, 'These methods override a parent or interface method without #[\\Override].');
    }

    private function overridesAParent(\ReflectionClass $class, string $method): bool
    {
        $parent = $class->getParentClass();
        if ($parent !== false && $parent->hasMethod($method)) {
            return true;
        }

        foreach ($class->getInterfaces() as $interface) {
            if ($interface->hasMethod($method)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<\ReflectionClass<object>>
     */
    private function sourceClasses(): array
    {
        $root = dirname(__DIR__, 2) . '/src/';
        $classes = [];

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            $relative = substr($file->getPathname(), strlen($root), -strlen('.php'));
            $name = self::NAMESPACE_PREFIX . str_replace('/', '\\', $relative);
            if (class_exists($name)) {
                $classes[] = new \ReflectionClass($name);
            }
        }

        static::assertNotEmpty($classes);

        return $classes;
    }
}
