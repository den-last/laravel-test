<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\NewNoteController;
use App\Http\Controllers\TagController;


Route::get('/test', function () {
    return view('welcome');
});
Route::get('/', [MainController::class, 'index'])->name('notes.index');
Route::get('/note/{id}', [MainController::class, 'show'])->name('note.show');
Route::get('/add-new', [NewNoteController::class, 'index'])->name('notes.create');
Route::post('/note-send', [NewNoteController::class, 'store'])->name('notes.store');

Route::get('/note/{id}/edit', [MainController::class, 'edit'])->name('note.edit');
Route::put('/note/{id}', [MainController::class, 'update'])->name('note.update');
Route::delete('/note/{id}', [MainController::class, 'destroy'])->name('note.destroy');

Route::get('/add-new-tag', [TagController::class, 'index'])->name('tags.create');
Route::post('/tag-send', [TagController::class, 'store'])->name('tags.store');
Route::get('/tag/{id}', [TagController::class, 'show'])->name('tag.show');
Route::get('/tag/{id}/edit', [TagController::class, 'edit'])->name('tag.edit');
Route::post('/tag/{id}', [TagController::class, 'update'])->name('tag.update');
Route::delete('/tag/{id}', [TagController::class, 'destroy'])->name('tag.destroy');




