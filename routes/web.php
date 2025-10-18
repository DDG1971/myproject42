<?php

use App\Http\Controllers\FacadeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return 'Laravel работает!';
});

Route::resource('news', NewsController::class);

Route::prefix('/admin')->group(function () {
    Route::get('/test/{id}/privet', [TestController::class, 'test']) -> name('route_test');
    Route::get('/test1', [TestController::class, 'test1']) -> name('route_test1');
    Route::get('/test2', [TestController::class, 'test2']) -> name('route_test2');
});

Route::resource('facades', FacadeController::class);


