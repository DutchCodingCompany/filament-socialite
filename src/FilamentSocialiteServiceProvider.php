<?php

namespace DutchCodingCompany\FilamentSocialite;

use DutchCodingCompany\FilamentSocialite\View\Components\Buttons;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Blade;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentSocialiteServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-socialite')
            ->hasConfigFile()
            ->hasTranslations()
            ->hasViews()
            ->hasRoute('web')
            ->hasMigration('create_socialite_users_table');
    }

    public function packageRegistered(): void
    {
        //
    }

    public function packageBooted(): void
    {
        Blade::componentNamespace('DutchCodingCompany\FilamentSocialite\View\Components', 'filament-socialite');
        Blade::component('buttons', Buttons::class);

        FilamentAsset::register([
            Css::make('filament-socialite-styles', __DIR__.'/../resources/dist/plugin.css')->loadedOnRequest(),
        ], package: 'filament-socialite');

        FilamentView::registerRenderHook(
            'panels::auth.login.form.after',
            static function (): ?string {
                $panel = Filament::getCurrentPanel();

                if (! $panel?->hasPlugin('filament-socialite')) {
                    return null;
                }

                /** @var \DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin $plugin */
                $plugin = $panel->getPlugin('filament-socialite');

                return Blade::render('<x-filament-socialite::buttons :show-divider="'.($plugin->getShowDivider() ? 'true' : 'false').'" />');
            },
        );

        $excludedUris = [
            '*/oauth/callback/*',
            'oauth/callback/*',
        ];

        // Laravel 13 renamed VerifyCsrfToken to PreventRequestForgery (VerifyCsrfToken remains as deprecated alias).
        if (class_exists(PreventRequestForgery::class)) {
            PreventRequestForgery::except($excludedUris);
        } elseif (class_exists(VerifyCsrfToken::class)) {
            VerifyCsrfToken::except($excludedUris);
        }
    }
}
