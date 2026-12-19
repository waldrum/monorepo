<?php

declare(strict_types=1);

namespace Waldrum\Wurzel\Contracts;

/**
 * Describes a Waldrum package.
 */
interface Package
{
    /**
     * Get the package slug.
     *
     * The slug is used as the configuration key and the view/translation namespace.
     */
    public function slug(): string;

    /**
     * Get the package title for the current locale.
     */
    public function title(): string;

    /**
     * Get the package version, or null when no version is available.
     */
    public function version(): ?string;
}