<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\StatsController;

Route::post('/check-status', [StatusController::class, 'check'])->name('api.check-status');
Route::post('/contact', [ContactController::class, 'submit'])->name('api.contact');
Route::get('/admin/stats', [StatsController::class, 'index'])->middleware('auth:sanctum')->name('api.admin.stats');
