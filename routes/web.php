<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentRecordController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/students', [StudentRecordController::class, 'index'])->name('students.index');   // view.php
    Route::get('/students/create', [StudentRecordController::class, 'create'])->name('students.create'); // form
    Route::post('/students', [StudentRecordController::class, 'store'])->name('students.store'); // process.php
    Route::delete('/students/{student}', [StudentRecordController::class, 'destroy'])->name('students.destroy'); // delete (+5)
});

// Quick redirect to table
Route::get('/', fn() => redirect()->route('students.index'));

require __DIR__.'/auth.php';
