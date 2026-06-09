<?php

namespace Devdojo\Notifications;

use Illuminate\Support\ServiceProvider;

class NotificationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/devdojo/notifications/settings.php', 'devdojo.notifications.settings');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/' => config_path('/'),
            ], 'notifications:config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'notifications:migrations');
        }

        // Feature toggle (default-on when no foundation config is present).
        if (! config('foundation.features.notifications', true)) {
            return;
        }

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }
}
