<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AuthController;
use App\Models\CalendarEvent; // Don't forget this!
use App\Models\Score;         // Don't forget this!
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// --- Publicly accessible routes ---
Route::get('/stats', [DashboardController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- Add these routes HERE (Outside the middleware for now) ---

// 1. SAVE CALENDAR EVENT
Route::post('/events', function (Request $request) {
    return CalendarEvent::create([
        'user_id'      => $request->user_id,
        'title'         => $request->title,
        'event_date'   => $request->event_date,
        'start_time'   => $request->start_time,
        'end_time'     => $request->end_time,
        'is_important' => $request->is_important ? 1 : 0,
    ]);
});

// 2. SAVE MEMORY GAME SCORE
Route::post('/scores', function (Request $request) {
    return Score::create([
        'user_id'    => $request->user_id,
        'difficulty' => $request->difficulty,
        'best_time'  => $request->best_time,
        'best_moves' => $request->best_moves,
    ]);
});

// --- Middleware Group (Leave empty or remove if not using Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

// GET existing events for a specific user
Route::get('/events', function (Request $request) {
    $events = App\Models\CalendarEvent::where('user_id', $request->query('user_id'))->get();
    
    // Convert 1/0 back to true/false for React
    return $events->map(function($event) {
        $event->is_important = (bool)$event->is_important;
        return $event;
    });
});