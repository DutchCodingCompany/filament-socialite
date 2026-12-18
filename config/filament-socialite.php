<?php

return [

    /*
    |--------------------------------------------------------------------------
    | OAuth callback middleware
    |--------------------------------------------------------------------------
    |
    | This option defines the middleware that is applied to the OAuth callback url.
    |
    */

    'middleware' => [
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Multi-panel OAuth callback route
    |--------------------------------------------------------------------------
    |
    | When enabled, a generic `/oauth/callback/{provider}` route (named
    | `oauth.callback`) is registered that determines the panel from the
    | encrypted `state` input. This only works for stateful OAuth apps.
    | Disable it if you only use the panel specific callback routes.
    |
    */

    'multi_panel_callback' => true,
];
