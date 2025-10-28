<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\SpeakerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// Events
Route::apiResource('events', EventController::class);

// Speakers
Route::get('speakers', [SpeakerController::class, 'index']);
Route::get('events/{event}/speakers', [SpeakerController::class, 'eventSpeakers']);
Route::post('events/{event}/speakers', [SpeakerController::class, 'store']);
Route::put('speakers/{speaker}', [SpeakerController::class, 'update']);
Route::delete('speakers/{speaker}', [SpeakerController::class, 'destroy']);

// Sessions
Route::get('sessions', [SessionController::class, 'index']);
Route::get('events/{event}/sessions', [SessionController::class, 'eventSessions']);
Route::post('events/{event}/sessions', [SessionController::class, 'store']);
Route::put('sessions/{session}', [SessionController::class, 'update']);
Route::delete('sessions/{session}', [SessionController::class, 'destroy']);

// Speaker-Session Assignment
Route::post('sessions/{session}/assign-speakers', [SessionController::class, 'assignSpeakers']);
Route::delete('sessions/{session}/speakers/{speaker}', [SessionController::class, 'removeSpeaker']);

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/
