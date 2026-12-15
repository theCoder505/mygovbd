<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\ServiceGroup;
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
            $sidebarServices = collect();
            $sidebarServiceGroups = collect();
            $sidebarUngroupedServices = collect();

            try {
                if (Schema::hasTable('services')) {
                    $sidebarServices = Schema::hasColumn('services', 'sort_order')
                        ? Service::ordered()->get()
                        : Service::orderBy('id')->get();

                    if (Schema::hasTable('service_groups') && Schema::hasColumn('services', 'service_group_id')) {
                        $sidebarServiceGroups = ServiceGroup::ordered()
                            ->with(['services' => fn ($q) => $q->ordered()])
                            ->get();

                        $sidebarUngroupedServices = $sidebarServices
                            ->filter(fn (Service $service) => empty($service->service_group_id))
                            ->values();
                    } else {
                        $sidebarUngroupedServices = $sidebarServices;
                    }
                }
            } catch (\Throwable $e) {
                $sidebarServices = collect();
                $sidebarServiceGroups = collect();
                $sidebarUngroupedServices = collect();
            }

            $view->with([
                'sidebarServices' => $sidebarServices,
                'sidebarServiceGroups' => $sidebarServiceGroups,
                'sidebarUngroupedServices' => $sidebarUngroupedServices,
            ]);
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
