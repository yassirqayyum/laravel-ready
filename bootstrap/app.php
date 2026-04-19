<?php

use Illuminate\Foundation\Application;
use Spatie\Permission\Middleware\RoleMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
                  ->withRouting(
                      web     : __DIR__ . '/../routes/web.php',
                      commands: __DIR__ . '/../routes/console.php',
                      health  : '/up',

                      then    : function () {
                          Route::middleware([ 'web', 'auth', 'verified', 'role:backend' ])
                               ->prefix('backend')
                               ->name('backend.')
                               ->group(base_path('routes/backend.php'));

                          Route::middleware([ 'web', 'auth:applicant' ])
                               ->prefix('applicant')
                               ->name('applicant.')
                               ->group(base_path('routes/applicant.php'));
                      }
                  )
                  ->withMiddleware(function ( Middleware $middleware ): void {

                      $middleware->alias([
                          'role'               => RoleMiddleware::class,
                          'permission'         => PermissionMiddleware::class,
                          'role_or_permission' => RoleOrPermissionMiddleware::class,
                      ]);

                  })
                  ->withExceptions(function ( Exceptions $exceptions ): void {
                      //
                  })->create();
