<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/experimental', function () {
    return "This is a dangerous experimental feature!";
})->middleware(\App\Http\Middleware\CheckFeatureFlag::class.':experimental_dashboard');
