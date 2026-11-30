<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Fruitcake\Cors\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Laravel\Jetstream\Http\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'permission.level-s-1' => \App\Http\Middleware\PermissionLevelS_1::class,
        'permission.level-s-2' => \App\Http\Middleware\PermissionLevelS_2::class,
        'permission.level-s-3' => \App\Http\Middleware\PermissionLevelS_3::class,
        'permission.level-s-4' => \App\Http\Middleware\PermissionLevelS_4::class,
        'permission.level-s-5' => \App\Http\Middleware\PermissionLevelS_5::class,

        'permission.level-0' => \App\Http\Middleware\PermissionLevel_0::class,
        'permission.level-1' => \App\Http\Middleware\PermissionLevel_1::class,

        'permission.level-All' => \App\Http\Middleware\PermissionLevel_All::class,
        'permission.level-General' => \App\Http\Middleware\PermissionLevel_General::class,
        'permission.level-0-10' => \App\Http\Middleware\PermissionLevel_0_10::class,
        'permission.level-0-10-20' => \App\Http\Middleware\PermissionLevel_0_10_20::class,
        'permission.level-0-10-20-30' => \App\Http\Middleware\PermissionLevel_0_10_20_30::class,
        'permission.level-0-30-40' => \App\Http\Middleware\PermissionLevel_0_30_40::class,
        'permission.level-10' => \App\Http\Middleware\PermissionLevel_10::class,
        'permission.level-10-20' => \App\Http\Middleware\PermissionLevel_10_20::class,
        'permission.level-10-30-40-50-60-70-80' => \App\Http\Middleware\PermissionLevel_10_30_40_50_60_70_80::class,
        'permission.level-20' => \App\Http\Middleware\PermissionLevel_20::class,
        'permission.level-20-30' => \App\Http\Middleware\PermissionLevel_20_30::class,
        'permission.level-20-30-40-50-60-70-80' => \App\Http\Middleware\PermissionLevel_20_30_40_50_60_70_80::class,
        'permission.level-30' => \App\Http\Middleware\PermissionLevel_30::class,
        'permission.level-30-40' => \App\Http\Middleware\PermissionLevel_30_40::class,
        'permission.level-30-50-60' => \App\Http\Middleware\PermissionLevel_30_50_60::class,
        'permission.level-30-40-50-60-70-80' => \App\Http\Middleware\PermissionLevel_30_40_50_60_70_80::class,
        'permission.level-40' => \App\Http\Middleware\PermissionLevel_40::class,
        'permission.level-50-60-70-80' => \App\Http\Middleware\PermissionLevel_50_60_70_80::class,
        'permission.level-50' => \App\Http\Middleware\PermissionLevel_50::class,
        'permission.level-60' => \App\Http\Middleware\PermissionLevel_60::class,
        'permission.level-90' => \App\Http\Middleware\PermissionLevel_90::class,
        'permission.level-999' => \App\Http\Middleware\PermissionLevel_999::class,
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
    ];
}
