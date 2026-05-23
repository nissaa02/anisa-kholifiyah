<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
    })->name('dashboard');

Route::get('/pantai-menganti', function () {
    return view('pantai-menganti');
})->name('pantai');

Route::get('/pantai-pitris-ocean', function () {
    return view('pitris-ocean-view');
})->name('pantai-pitris-ocean');

 Route::get('/wisata', function () {
    return view('wisata');
})->name('wisata');   

Route::get('/wisata-pantai', function () {
    return view('wisata-pantai');
})->name('wisata-pantai');

Route::get('/goa-jatijajar', function () {
    return view('goa-jatijajar');
})->name('goa-jatijajar');

Route::get('/curug-kebumen', function () {
    return view('curug-kebumen');
})->name('curug-kebumen');