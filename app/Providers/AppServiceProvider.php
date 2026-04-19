<?php

namespace App\Providers;

use App\Enums\GuardEnum;
use Illuminate\Pagination\Paginator;
use App\Enums\BackendPermissionEnum;
use Illuminate\Support\ServiceProvider;
use Opcodes\LogViewer\Facades\LogViewer;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Paginator::useBootstrapFive();

        LogViewer::auth(function ($request) {
            return $request->user()
                && $request->user()->hasRole(GuardEnum::BACKEND->value)
                && $request->user()->hasPermissionTo(BackendPermissionEnum::MANAGE_PRIMARY_SETTINGS->value);
        });
    }


}
