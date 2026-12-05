<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// CreativeHub Landing Page
Route::get('/landing', function () {
    return view('landing.index');
})->name('landing');

Route::get('/products', function () {
    return view('products.index');
})->name('products.index');