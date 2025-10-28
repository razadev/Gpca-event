<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Web\EventController;
use App\Http\Controllers\Web\SessionController;
use App\Http\Controllers\Web\SpeakerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/*
Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', [UserController::class, 'index']);
*/
Route::get('/', [EventController::class, 'index'])->name('home');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::get('/events/{event}/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
Route::post('/events/{event}/speakers', [SpeakerController::class, 'store'])->name('speakers.store');

Route::get('/events/{event}/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
Route::post('/events/{event}/sessions', [SessionController::class, 'store'])->name('sessions.store');

Route::get('/sessions/{session}/assign-speakers', [SessionController::class, 'assignSpeakers'])->name('sessions.assign-speakers');
Route::post('/sessions/{session}/assign-speakers', [SessionController::class, 'storeAssignedSpeakers'])->name('sessions.store-assigned-speakers');
/*
Route::get('/', [EventController::class, 'index'])->name('home');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::get('/events/{event}/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
Route::post('/events/{event}/speakers', [SpeakerController::class, 'store'])->name('speakers.store');

Route::get('/events/{event}/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
Route::post('/events/{event}/sessions', [SessionController::class, 'store'])->name('sessions.store');
*/
//Route::get('/sessions/{session}/assign-speakers', [SessionController::class, 'assignSpeakers'])->name('
