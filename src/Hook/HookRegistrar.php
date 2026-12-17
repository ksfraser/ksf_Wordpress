<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Hook;

/**
 * Registers hook definitions through injected add_action/add_filter callables.
 *
 * @requirement NFR-003
 */
final class HookRegistrar
{
    /** @var callable */
    private $addAction;

    /** @var callable */
    private $addFilter;

    public function __construct(callable $addAction, callable $addFilter)
    {
        $this->addAction = $addAction;
        $this->addFilter = $addFilter;
    }

    public function registerAction(HookDefinition $definition): void
    {
        ($this->addAction)(
            $definition->name(),
            $definition->callback(),
            $definition->priority(),
            $definition->acceptedArgs()
        );
    }

    public function registerFilter(HookDefinition $definition): void
    {
        ($this->addFilter)(
            $definition->name(),
            $definition->callback(),
            $definition->priority(),
            $definition->acceptedArgs()
        );
    }
}
