<?php

namespace DutchCodingCompany\FilamentSocialite\Tests;

use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Blade;

class ProviderIconTest extends TestCase
{
    public function testIconAcceptsString(): void
    {
        $provider = Provider::make('github')->icon('heroicon-o-user');

        $this->assertSame('heroicon-o-user', $provider->getIcon());
    }

    public function testIconAcceptsEnum(): void
    {
        $provider = Provider::make('github')->icon(Heroicon::OutlinedUser);

        $this->assertSame(Heroicon::OutlinedUser, $provider->getIcon());
    }

    public function testIconCanBeFilled(): void
    {
        $provider = Provider::make('github')->fill(['icon' => Heroicon::OutlinedUser]);

        $this->assertSame(Heroicon::OutlinedUser, $provider->getIcon());
    }

    public function testButtonsRenderEnumIcon(): void
    {
        FilamentSocialitePlugin::current()->providers([
            Provider::make('github')->label('GitHub')->icon(Heroicon::OutlinedUser),
        ]);

        $html = Blade::render('<x-filament-socialite::buttons />');

        $this->assertStringContainsString('GitHub', $html);
        $this->assertStringContainsString('fi-icon', $html);
        $this->assertStringContainsString('<svg', $html);
    }
}
