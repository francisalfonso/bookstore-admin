<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books', BookController::class);

Route::get('books-export', [BookController::class, 'export'])->name('books.export');
Route::post('books-import', [BookController::class, 'import'])->name('books.import');
