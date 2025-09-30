<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobsController;

Route::get('/', function () {
    return view('home');
});
Route::resource('jobs', JobsController::class);
Route::get('/contact', function () {
    return view('contact');
});
