<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/status', [PageController::class, 'status'])->name('status');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact/success', fn() => view('pages.contact-success'))->name('contact.success');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/records', [App\Http\Controllers\Admin\RecordController::class, 'index'])->name('records');
    Route::get('/records/create', [App\Http\Controllers\Admin\RecordController::class, 'create'])->name('records.create');
    Route::post('/records', [App\Http\Controllers\Admin\RecordController::class, 'store'])->name('records.store');
    Route::get('/records/{applicant}/edit', [App\Http\Controllers\Admin\RecordController::class, 'edit'])->name('records.edit');
    Route::put('/records/{applicant}', [App\Http\Controllers\Admin\RecordController::class, 'update'])->name('records.update');
    Route::delete('/records/{applicant}', [App\Http\Controllers\Admin\RecordController::class, 'destroy'])->name('records.destroy');

    Route::middleware('admin')->group(function () {
        Route::get('/seed', [App\Http\Controllers\Admin\SeederController::class, 'index'])->name('seed');
        Route::post('/seed/user', [App\Http\Controllers\Admin\SeederController::class, 'storeUser'])->name('seed.user');
        Route::post('/seed/applicants', [App\Http\Controllers\Admin\SeederController::class, 'storeApplicants'])->name('seed.applicants');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
