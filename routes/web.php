<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home',['nama'=>"Samuel Handerson Halim"]);
});

Route::get('/about', function () {
    return view('about',['nama'=>"Samuel Handerson Halim"],['hobi'=>"Nonton Film, Musik, Game"],);
});

Route::get('/kalkulator', function () {
    return view('kalkulator');
});

Route::get('/galeri', function () {
    return view('galeri');
});