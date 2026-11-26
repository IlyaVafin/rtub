<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/rtub_admin')->group(function () {
   Route::get('/', [\App\Http\Controllers\AdminController::class, 'login']);
   Route::get("/videos", [\App\Http\Controllers\AdminController::class, 'index'])->middleware('admin');
    Route::get('/logout', [\App\Http\Controllers\AdminController::class, 'logout'])->middleware('admin');
   Route::post("/auth", [\App\Http\Controllers\AdminController::class, 'auth']);
   Route::post('/videos/{video}/approve', [\App\Http\Controllers\AdminController::class, 'approve'])->name('videos.approve')->middleware('admin');
   Route::post('/videos/{video}/reject', [\App\Http\Controllers\AdminController::class, 'reject'])->name('videos.reject')->middleware('admin');
});
