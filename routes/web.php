<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LibraryController::class, 'home'])->name('home');
Route::get('/books', [LibraryController::class, 'index'])->name('books.index');
Route::get('/search-suggestions', [LibraryController::class, 'searchSuggestions'])->name('books.search-suggestions');
Route::get('/books/{book:slug}', [LibraryController::class, 'show'])->name('books.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/books/{book:slug}/read', [LibraryController::class, 'read'])->name('books.read');
    Route::get('/books/{book:slug}/download', [LibraryController::class, 'download'])->name('books.download');
    Route::post('/books/{book:slug}/purchase', [LibraryController::class, 'purchase'])->name('books.purchase');
    Route::post('/books/{book:slug}/bookmark', [LibraryController::class, 'toggleBookmark'])->name('books.bookmark');
    Route::post('/books/{book:slug}/rate', [LibraryController::class, 'rate'])->name('books.rate');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('dashboard'))->name('dashboard');
    Route::get('/google-books/search', [AdminBookController::class, 'searchGoogleBooks'])->name('google-books.search');
    Route::resource('books', AdminBookController::class)->except('show');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category:slug}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category:slug}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category:slug}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
});

require __DIR__.'/auth.php';
