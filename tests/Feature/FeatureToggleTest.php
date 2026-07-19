<?php

namespace Devdojo\Notifications\Tests\Feature;

use Devdojo\Notifications\Tests\TestCase;
use Illuminate\Support\Facades\Route;

/**
 * Class-based so the foundation feature flag can be flipped before the
 * service provider boots (the flag is read at boot time).
 */
class FeatureToggleTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('foundation.features.notifications', false);
    }

    public function test_routes_are_not_registered_when_the_feature_is_disabled(): void
    {
        $this->assertFalse(Route::has('wave.notification.read'));
    }

    public function test_config_is_still_merged_when_the_feature_is_disabled(): void
    {
        $this->assertTrue(config('devdojo.notifications.settings.default_preferences.email_notifications'));
    }
}
