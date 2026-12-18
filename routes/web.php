<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('catalog.index'));

Route::prefix('catalog')->name('catalog.')->controller(CatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/category/{category?}', 'byCategory')->name('category');
    Route::get('/code/{code}', 'byCode')
        ->where('code', '[A-Z]{2}-[0-9]{2}')->name('code');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});

Route::resource('products', ProductController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->only(['index', 'destroy']);

Route::get('/feedback', [PageController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/feedback', [PageController::class, 'feedbackSend'])->name('feedback.send');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return "Привет, {$name}!";
})->where('name', '\p{L}+');
