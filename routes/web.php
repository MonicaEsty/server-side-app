<?php

use Illuminate\Support\Facades\Route;

// Route default
Route::get('/', function () {
    return view('welcome');
});

// Route halo
Route::get('/halo', function () {
    return "Hello World dari Laravel!";
});

// Route kontak
Route::get('/kontak', function () {
    return view('kontak');
});
