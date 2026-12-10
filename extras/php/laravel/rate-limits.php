<?php

declare(strict_types=1);

/*
 * Límites de peticiones para Laravel. Pega esto en AppServiceProvider::boot()
 * y agrega 'throttle:app' al grupo web en bootstrap/app.php:
 *
 *     $middleware->web(append: ['throttle:app']);
 *
 * Luego usa 'throttle:auth' en ingreso y recuperación, 'throttle:writes' en los
 * grupos que guardan datos y 'throttle:exports' en las descargas pesadas.
 * Los valores salen de config/limits.php (ver limits.php en esta carpeta).
 */

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

// Rutas públicas de acceso: por IP (aparte del límite por cuenta del formulario).
RateLimiter::for('auth', fn (Request $request) => Limit::perMinute(20)->by((string) $request->ip()));

// Toda la app: por persona si inició sesión, si no por IP.
RateLimiter::for('app', fn (Request $request) => Limit::perMinute((int) config('limits.app_per_minute'))
    ->by($request->user()?->getAuthIdentifier() !== null ? 'u:'.$request->user()->getAuthIdentifier() : 'ip:'.$request->ip()));

// Escrituras: por persona y por IP; las lecturas no cuentan.
RateLimiter::for('writes', fn (Request $request) => $request->isMethodSafe()
    ? Limit::none()
    : [
        Limit::perMinute((int) config('limits.writes_per_minute'))->by('u:'.($request->user()?->getAuthIdentifier() ?? 'anon')),
        Limit::perMinute((int) config('limits.writes_per_minute') * 3)->by('ip:'.$request->ip()),
    ]);

// Descargas y exportaciones: pocas por persona.
RateLimiter::for('exports', fn (Request $request) => Limit::perMinute((int) config('limits.exports_per_minute'))
    ->by('u:'.($request->user()?->getAuthIdentifier() ?? $request->ip())));
