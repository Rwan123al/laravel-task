<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\NoteController;

// WELCOME PAGE
Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD PAGE
Route::get('/dashboard', function () {
    return view('dashboard');
});

// TASK 2-1 CRUD ROUTES
Route::prefix('db')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('sections', SectionController::class);
    Route::resource('notes', NoteController::class);
});

// CSS FILES
Route::get('/css/{file}', function ($file) {
    $path = resource_path('css/' . $file);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, ['Content-Type' => 'text/css']);
});
