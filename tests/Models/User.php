<?php

namespace Devdojo\Notifications\Tests\Models;

use Devdojo\Notifications\Traits\HasNotificationPreferences;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Minimal host User stub used to prove the package works against an
 * application that provides its own User model.
 */
class User extends Authenticatable
{
    use HasNotificationPreferences, Notifiable;

    protected $table = 'users';

    protected $guarded = [];
}
