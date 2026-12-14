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
                if (Schema::hasTable('services')) {
                    $sidebarServices = Schema::hasColumn('services', 'sort_order')
                        ? Service::ordered()->get()
                        : Service::orderBy('id')->get();
                } else {
                    $sidebarServices = collect();
                }
            } catch (\Throwable $e) {
                $sidebarServices = collect();
            }

            $view->with('sidebarServices', $sidebarServices);
        });

        View::composer(['layouts.dashboard-header', 'layouts.sidebars.*'], function ($view) {
            $navUnreadNotificationsCount = 0;
            $navRecentNotifications = collect();
            $adminUnreadNotificationsCount = 0;
            $adminRecentNotifications = collect();

            try {
                if (auth()->check() && Schema::hasTable('notifications')) {
                    $user = auth()->user();
                    $navUnreadNotificationsCount = $user->unreadNotifications()->count();
                    $navRecentNotifications = $user->notifications()->latest()->limit(6)->get();

                    if ((int) $user->role === 1) {
                        $adminUnreadNotificationsCount = $navUnreadNotificationsCount;
                        $adminRecentNotifications = $navRecentNotifications;
                    }
                }
            } catch (\Throwable $e) {
                $navUnreadNotificationsCount = 0;
                $navRecentNotifications = collect();
                $adminUnreadNotificationsCount = 0;
                $adminRecentNotifications = collect();
            }

            $view->with([
                'navUnreadNotificationsCount' => $navUnreadNotificationsCount,
                'navRecentNotifications' => $navRecentNotifications,
                'adminUnreadNotificationsCount' => $adminUnreadNotificationsCount,
                'adminRecentNotifications' => $adminRecentNotifications,
            ]);
        });
    }
}
