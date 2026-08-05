<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — no CSRF, used by the Flutter desktop app
|--------------------------------------------------------------------------
*/

Route::post('/chat', [ChatController::class, 'ask']);
