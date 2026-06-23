<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging;


class FirebaseService
{
    public static function messaging(): Messaging
    {
        return (new Factory)
            ->withServiceAccount(
                base_path(config('services.firebase_credentials'))
            )
            ->createMessaging();
    }
}
