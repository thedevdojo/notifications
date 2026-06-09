<?php

namespace Devdojo\Notifications\Traits;

trait HasNotificationPreferences
{
    /**
     * Cast the notification_preferences column to an array.
     * Eloquent calls this automatically when the model boots.
     */
    public function initializeHasNotificationPreferences(): void
    {
        $this->mergeCasts(['notification_preferences' => 'array']);
    }

    /**
     * Get a single notification preference, falling back to the package default.
     */
    public function notificationPreference(string $key, $default = null)
    {
        $preferences = $this->notification_preferences ?? config('devdojo.notifications.settings.default_preferences', []);

        // Security alerts can never be turned off.
        if ($key === 'security_alerts') {
            return true;
        }

        return $preferences[$key] ?? $default ?? config("devdojo.notifications.settings.default_preferences.{$key}");
    }
}
