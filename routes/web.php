<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/about', function () {
    return view('about-me');
});

Route::get('/contact', function () {
    return view('contact-me');
});

Route::post('/contact', function () {

    return redirect('/contact')->with('success', 'تم إرسال رسالتك بنجاح! شكراً لتواصلك معي.');
});
