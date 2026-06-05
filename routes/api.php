<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\GoogleBooksController;
use Illuminate\Support\Facades\Route;

Route::get('/books', [BookController::class, 'index'])->name('api.books.index');
Route::get('/books/{book:slug}', [BookController::class, 'show'])->name('api.books.show');

Route::get('/google-books', [GoogleBooksController::class, 'search'])->name('api.google-books.search');
Route::get('/google-books/{volumeId}', [GoogleBooksController::class, 'show'])->name('api.google-books.show');
