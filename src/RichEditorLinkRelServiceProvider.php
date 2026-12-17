<?php

declare(strict_types=1);

namespace OccTherapist\RichEditorLinkRelForFilament;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class RichEditorLinkRelServiceProvider extends PackageServiceProvider
{
    public static string $name = 'rich-editor-link-rel-for-filament';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasTranslations();
    }
}
