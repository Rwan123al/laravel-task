<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

// WELCOME PAGE
Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD PAGE
Route::get('/dashboard', function () {
    return view('dashboard');
});

// TASK 3-1: NOTES READ ROUTES
Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show');

// CSS FILES
Route::get('/css/{file}', function ($file) {
    $path = resource_path('css/' . $file);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, ['Content-Type' => 'text/css']);
});
