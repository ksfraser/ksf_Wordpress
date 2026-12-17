<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\Hook;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Hook\HookDefinition;
use ksfraser\Wordpress\Hook\HookRegistrar;

final class HookRegistrarTest extends TestCase
{
    public function testRegistersActionsAndFilters(): void
    {
        $actions = [];
        $filters = [];
        $callback = static function (): void {
        };

        $registrar = new HookRegistrar(
            static function (string $name, callable $hookCallback, int $priority, int $args) use (&$actions): void {
                $actions[] = [$name, $hookCallback, $priority, $args];
            },
            static function (string $name, callable $hookCallback, int $priority, int $args) use (&$filters): void {
                $filters[] = [$name, $hookCallback, $priority, $args];
            }
        );

        $definition = new HookDefinition('init', $callback, 12, 2);
        $registrar->registerAction($definition);
        $registrar->registerFilter($definition);

        $this->assertSame(['init', $callback, 12, 2], $actions[0]);
        $this->assertSame(['init', $callback, 12, 2], $filters[0]);
    }

    public function testRejectsInvalidDefinition(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new HookDefinition('', static function (): void {
        });
    }
}
