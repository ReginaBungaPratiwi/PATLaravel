<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        // middleware global Laravel (bisa abaikan ini dulu)
    ];

    protected $middlewareGroups = [
        'web' => [
            // middleware grup web
        ],

        'api' => [
            // middleware grup API
        ],
    ];

    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'role' => \App\Http\Middleware\RoleMiddleware::class, // ✅ tambahkan ini
        // middleware lainnya
    ];
}
