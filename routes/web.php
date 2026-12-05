<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pozdrav', function () {
    return 'Pozdrav iz moje Laravel aplikacije!';
});

Route::get('/pozdrav/{ime}', function (string $ime) {
    return 'Pozdravljen, ' . e($ime) . '!';
});

use App\Http\Controllers\PageController;

Route::get('/o-nas', [PageController::class, 'about']);
Route::get('/pozdrav/{ime}', [PageController::class, 'greet']);
Route::get('/info', [PageController::class, 'info']);

use App\Http\Controllers\AuthorController;

Route::resource('authors', AuthorController::class);

use App\Http\Controllers\BookController;

Route::redirect('/', '/books');

Route::get('/o-nas', [PageController::class, 'about']);
Route::get('/pozdrav/{ime}', [PageController::class, 'greet']);
Route::get('/info', [PageController::class, 'info']);

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);