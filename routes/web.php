<?php

use Illuminate\Support\Facades\Route;

// Cambiamos 'welcome' por 'home'
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/registro', function () {
    return view('registro');
})->name('registro');

Route::get('/actividades', function () {
    return view('actividades');
})->name('actividades');