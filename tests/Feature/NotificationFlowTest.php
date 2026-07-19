<?php

use Devdojo\Notifications\Tests\Models\User;
use Devdojo\Notifications\Tests\Support\TestNotification;

function createUser(string $email): User
{
    return User::create(['name' => 'Test', 'email' => $email]);
}

it('stores database notifications in the package-provided table', function () {
    $user = createUser('notify@example.com');

    $user->notify(new TestNotification('Welcome aboard'));

    expect($user->notifications)->toHaveCount(1)
        ->and($user->notifications->first()->data)->toBe(['message' => 'Welcome aboard'])
        ->and($user->notifications->first()->read_at)->toBeNull();
});

it('tracks unread notifications and marks them as read', function () {
    $user = createUser('unread@example.com');

    $user->notify(new TestNotification('One'));
    $user->notify(new TestNotification('Two'));

    expect($user->unreadNotifications()->count())->toBe(2);

    $user->unreadNotifications->first()->markAsRead();

    expect($user->fresh()->unreadNotifications()->count())->toBe(1);
});

it('deletes a notification through the mark-as-read endpoint', function () {
    $user = createUser('endpoint@example.com');
    $user->notify(new TestNotification);
    $notification = $user->notifications()->first();

    $this->actingAs($user)
        ->post("notification/read/{$notification->id}", ['listid' => 'list-7'])
        ->assertOk()
        ->assertJson([
            'type' => 'success',
            'message' => 'Marked Notification as Read',
            'listid' => 'list-7',
        ]);

    expect($user->notifications()->count())->toBe(0);
});

it('returns an error for an unknown notification id', function () {
    $user = createUser('missing@example.com');

    $this->actingAs($user)
        ->post('notification/read/does-not-exist')
        ->assertOk()
        ->assertJson([
            'type' => 'error',
            'message' => 'Could not find the specified notification.',
        ]);
});

it('cannot delete another user\'s notification', function () {
    $owner = createUser('owner@example.com');
    $intruder = createUser('intruder@example.com');
    $owner->notify(new TestNotification);
    $notification = $owner->notifications()->first();

    $this->actingAs($intruder)
        ->post("notification/read/{$notification->id}")
        ->assertOk()
        ->assertJson(['type' => 'error']);

    expect($owner->notifications()->count())->toBe(1);
});

it('redirects guests to login', function () {
    $this->post('notification/read/some-id')->assertRedirect(route('login'));
});
