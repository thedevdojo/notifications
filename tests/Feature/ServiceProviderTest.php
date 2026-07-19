<?php

use Devdojo\Notifications\NotificationsServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

it('boots the service provider and merges the default preferences config', function () {
    expect(config('devdojo.notifications.settings.default_preferences'))->toBe([
        'email_notifications' => true,
        'marketing_emails' => true,
        'product_updates' => true,
        'blog_notifications' => false,
        'security_alerts' => true,
    ]);
});

it('registers the mark-as-read route', function () {
    expect(Route::has('wave.notification.read'))->toBeTrue();

    $route = Route::getRoutes()->getByName('wave.notification.read');

    expect($route->uri())->toBe('notification/read/{id}')
        ->and($route->methods())->toContain('POST')
        ->and($route->gatherMiddleware())->toContain('web', 'auth');
});

it('exposes the config and migrations publish tags', function () {
    expect(ServiceProvider::pathsToPublish(NotificationsServiceProvider::class, 'notifications:config'))
        ->not->toBeEmpty()
        ->and(ServiceProvider::pathsToPublish(NotificationsServiceProvider::class, 'notifications:migrations'))
        ->not->toBeEmpty();
});

it('creates the notifications table and the users preferences column via its migrations', function () {
    expect(Schema::hasTable('notifications'))->toBeTrue()
        ->and(Schema::hasColumns('notifications', ['id', 'type', 'notifiable_type', 'notifiable_id', 'data', 'read_at']))->toBeTrue()
        ->and(Schema::hasColumn('users', 'notification_preferences'))->toBeTrue();
});
