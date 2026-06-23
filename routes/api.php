<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Api\AuthController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/send-notification', [NotificationController::class, 'send']);



Route::get('/firebase-test', function () {
    try {
        $messaging = app('firebase.messaging');

        return response()->json([
            'success' => true,
            'message' => 'Firebase is connected 🎉'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Firebase connection failed',
            'error' => $e->getMessage()
        ], 500);
    }
});



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
