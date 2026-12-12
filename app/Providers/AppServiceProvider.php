<?php

namespace App\Providers;

use App\Models\Service;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('layouts.sidebars.*', function ($view) {
            try {
                $sidebarServices = Schema::hasTable('services')
                    ? Service::orderBy('id')->get()
                    : collect();
            } catch (\Throwable $e) {
                $sidebarServices = collect();
            }

            $view->with('sidebarServices', $sidebarServices);
        });
    }
}
