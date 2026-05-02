<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('articles', ArticleController::class);
});

// Image proxy is public so articles can be viewed by anyone (if that's the intent)
// or move inside auth if articles are private.
Route::get('/articles/{article}/image', [ArticleController::class, 'image'])->name('articles.image');

require __DIR__.'/settings.php';
