<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Hook;

/**
 * Immutable definition of a WordPress hook registration.
 *
 * @requirement NFR-003
 */
final class HookDefinition
{
    /** @var string */
    private $name;

    /** @var callable */
    private $callback;

    /** @var int */
    private $priority;

    /** @var int */
    private $acceptedArgs;

    public function __construct(string $name, callable $callback, int $priority = 10, int $acceptedArgs = 1)
    {
        if ($name === '') {
            throw new \InvalidArgumentException('Hook name cannot be empty');
        }
        if ($priority < 0 || $acceptedArgs < 1) {
            throw new \InvalidArgumentException('Priority and accepted args must be positive');
        }

        $this->name = $name;
        $this->callback = $callback;
        $this->priority = $priority;
        $this->acceptedArgs = $acceptedArgs;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function callback(): callable
    {
        return $this->callback;
    }

    public function priority(): int
    {
        return $this->priority;
    }

    public function acceptedArgs(): int
    {
        return $this->acceptedArgs;
    }
}
