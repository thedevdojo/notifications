<?php

namespace Devdojo\Notifications\Tests;

use Devdojo\Notifications\NotificationsServiceProvider;
use Devdojo\Notifications\Tests\Models\User;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            NotificationsServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Point the app at the test User model.
        $app['config']->set('auth.providers.users.model', User::class);
    }

    protected function defineRoutes($router): void
    {
        // The auth middleware redirects guests here.
        $router->get('/login', fn () => 'login')->name('login');
    }

    protected function defineDatabaseMigrations(): void
    {
        $paths = [
            // Host users table (test stub).
            __DIR__.'/database/migrations',
            // Package notifications migrations.
            __DIR__.'/../database/migrations',
        ];

        foreach (array_filter($paths, 'is_dir') as $path) {
            $this->loadMigrationsFrom($path);
        }
    }
}
