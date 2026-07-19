<?php

namespace Devdojo\Notifications\Tests\Support;

use Illuminate\Notifications\Notification;

/**
 * A minimal database-channel notification used to exercise the
 * package-provided notifications table.
 */
class TestNotification extends Notification
{
    public function __construct(public string $message = 'Hello') {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return ['message' => $this->message];
    }
}
