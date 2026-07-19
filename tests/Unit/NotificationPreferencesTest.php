<?php

use Devdojo\Notifications\Tests\Models\User;

function makeUser(array $attributes = []): User
{
    return User::create(array_merge([
        'name' => 'Test',
        'email' => uniqid().'@example.com',
    ], $attributes));
}

it('falls back to the package defaults when the user has no stored preferences', function () {
    $user = makeUser();

    expect($user->notificationPreference('email_notifications'))->toBeTrue()
        ->and($user->notificationPreference('marketing_emails'))->toBeTrue()
        ->and($user->notificationPreference('blog_notifications'))->toBeFalse();
});

it('prefers the user\'s stored preferences over the defaults', function () {
    $user = makeUser([
        'notification_preferences' => ['email_notifications' => false, 'blog_notifications' => true],
    ]);

    expect($user->notificationPreference('email_notifications'))->toBeFalse()
        ->and($user->notificationPreference('blog_notifications'))->toBeTrue();
});

it('never allows security alerts to be turned off', function () {
    $user = makeUser([
        'notification_preferences' => ['security_alerts' => false],
    ]);

    expect($user->notificationPreference('security_alerts'))->toBeTrue();
});

it('falls back to the explicit default for a key the user has not set', function () {
    $user = makeUser([
        'notification_preferences' => ['email_notifications' => true],
    ]);

    expect($user->notificationPreference('custom_channel', 'fallback'))->toBe('fallback');
});

it('falls back to the package default for a missing key when no explicit default is given', function () {
    $user = makeUser([
        'notification_preferences' => ['email_notifications' => false],
    ]);

    // Not stored on the user, no explicit default → package default (true).
    expect($user->notificationPreference('product_updates'))->toBeTrue();
});

it('casts notification_preferences to an array that round-trips through the database', function () {
    $user = makeUser();
    $user->notification_preferences = ['email_notifications' => false, 'marketing_emails' => true];
    $user->save();

    $fresh = User::find($user->id);

    expect($fresh->notification_preferences)->toBeArray()
        ->toBe(['email_notifications' => false, 'marketing_emails' => true]);
});
