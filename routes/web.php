<?php

use Illuminate\Support\Facades\Route;

Route::get( '/home', function () {
    return view('home');
});

Route::get('/users', function () {
    return view('users');
});

