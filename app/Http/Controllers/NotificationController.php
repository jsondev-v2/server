<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;


class NotificationController extends Controller
{
public function send(Request $request)
{
    $request->validate([
        'token' => 'required',
        'title' => 'required',
        'body' => 'required',
    ]);

    $messaging = FirebaseService::messaging();

    $message = \Kreait\Firebase\Messaging\CloudMessage::fromArray([
        'token' => $request->token,
        'notification' => [
            'title' => $request->title,
            'body' => $request->body,
        ],
        'android' => [
            'priority' => 'high',
        ],
        'apns' => [
            'headers' => [
                'apns-priority' => '10',
            ],
        ],
    ]);

    try {
        $messaging->send($message);

        return response()->json([
            'success' => true,
            'message' => 'Notification sent'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
}
