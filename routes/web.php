<?php

use App\Http\Controllers\Google\GoogleController;
use Illuminate\Support\Facades\Route;
use LucianoTonet\GroqLaravel\Facades\Groq;
//Route::get('/', function () {
//    return view('welcome');
//});
//
////Route::prefix('auth')->group(function () {
////    Route::get('/google/redirect', [GoogleController::class, 'redirect']);
////    Route::get('/google/callback', [GoogleController::class, 'callback']);
////});
Route::get('/groq/models', function () {
    $models = Groq::models()->list();
    var_dump(function_exists('highlight_file'));
    return collect($models['data'])
        ->map(fn ($model) => [
            'id' => $model['id'],
            'active' => $model['active'] ?? null,
            'context_window' => $model['context_window'] ?? null,
        ])
        ->values();
});
