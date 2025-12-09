<?php

use App\Http\Controllers\BiodataControlller;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/', // path route
    [
        BiodataControlller::class,
        'index',
    ]
)->name('biodata.index');

Route::get('/show-category', [CategoryController::class, 'showAll'])->name('show.category');

Route::get('/insert-category', [CategoryController::class, 'formInsert'])->name('insert.category');

Route::post('/insert-category', [CategoryController::class, 'create'])->name('post.insert.category');

Route::get(
    '/edit-category/{id}',
    [CategoryController::class,
        'formEdit',
    ])->name('edit.category');

Route::get('/edit-category', function () {
    return redirect()->route('show.category')
        ->with('status', 'Pilih data yang ingin diedit.');
});

Route::post('/edit-category', [CategoryController::class, 'edit'])->name('post.edit.category');

Route::delete('/delete-category/{id}', [CategoryController::class, 'destroy'])->name('delete.category');
