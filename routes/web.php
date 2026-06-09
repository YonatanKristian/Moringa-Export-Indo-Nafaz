<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ResourceController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/product', [ProductController::class, 'index'])->name('product');

Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.detail');

Route::get('/service', [ServiceController::class, 'index'])->name('service');


Route::get('/resources', [ResourceController::class, 'index'])->name('resource');
Route::get('/cultivation', [ResourceController::class, 'cultivation'])->name('cultivation');
Route::get('/planting', [ResourceController::class, 'planting'])->name('planting');