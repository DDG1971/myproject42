<?php

use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return 'Laravel работает!';
});

//Route::resource('news', App\Http\Controllers\NewsController::class);
Route::get('/news', [NewsController::class, 'index']);


