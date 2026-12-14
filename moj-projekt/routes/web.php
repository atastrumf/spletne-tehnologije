<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ShowController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/shows');

Route::resource('shows', ShowController::class);
Route::resource('authors', AuthorController::class);
