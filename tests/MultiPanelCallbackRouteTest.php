<?php

namespace DutchCodingCompany\FilamentSocialite\Tests;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\Attributes\DefineEnvironment;

class MultiPanelCallbackRouteTest extends TestCase
{
    public function testMultiPanelCallbackRouteIsRegisteredByDefault(): void
    {
        $this->assertTrue(Route::has('oauth.callback'));
    }

    #[DefineEnvironment('disableMultiPanelCallback')]
    public function testMultiPanelCallbackRouteIsNotRegisteredWhenDisabled(): void
    {
        $this->assertFalse(Route::has('oauth.callback'));
        $this->assertTrue(Route::has('socialite.filament.'.static::getPanelName().'.oauth.callback'));
    }

    /**
     * Routes are registered while the application boots, so the config has to be set before that.
     */
    protected function disableMultiPanelCallback(Application $app): void
    {
        $app['config']->set('filament-socialite.multi_panel_callback', false);
    }
}
