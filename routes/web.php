<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;




Route::get('/', [NoteController::class, 'index'])->name('notes.index');
Route::get('/create', [NoteController::class, 'create'])->name('notes.create');
Route::post('/store', [NoteController::class, 'store'])->name('notes.store');
Route::get('/note/{id}', [NoteController::class, 'show'])->name('notes.show');
Route::get('/note/{id}/edit', [NoteController::class, 'edit'])->name('notes.edit');
Route::post('/note/{id}/update', [NoteController::class, 'update'])->name('notes.update');
Route::delete('/note/{id}', [NoteController::class, 'destroy'])->name('notes.destroy');
