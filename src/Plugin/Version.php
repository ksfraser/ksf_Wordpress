<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Plugin;

final class Version
{
    public function atLeast(string $actual, string $minimum): bool
    {
        if ($minimum === '') {
            return true;
        }

        return version_compare($this->normalize($actual), $this->normalize($minimum), '>=');
    }

    private function normalize(string $version): string
    {
        return ltrim(trim($version), "vV");
    }
}
