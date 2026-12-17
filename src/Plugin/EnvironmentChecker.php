<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Plugin;

final class EnvironmentChecker
{
    /** @var Version */
    private $version;

    public function __construct(?Version $version = null)
    {
        $this->version = $version ?: new Version();
    }

    public function isPhpCompatible(string $actual, string $minimum): bool
    {
        return $this->version->atLeast($actual, $minimum);
    }

    public function isWordPressCompatible(string $actual, string $minimum): bool
    {
        if ($minimum === '') {
            return true;
        }

        return $this->version->atLeast($actual, $minimum);
    }
}
