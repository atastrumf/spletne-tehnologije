<?php

use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\ShowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('shows', ShowController::class)
    ->only(['index', 'show', 'store'])
    ->names('api.shows');

Route::get('/authors/{author}/shows', [AuthorController::class, 'shows'])
    ->name('api.authors.shows');

Route::apiResource('authors', AuthorController::class)
    ->only(['index', 'show'])
    ->names('api.authors');
