<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/projects');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

    Route::middleware('role:klien')->group(function () {
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::post('/projects/{project}/bids/{bid}/award', [BidController::class, 'award'])->name('bids.award');
        Route::post('/projects/{project}/bids/{bid}/rating', [RatingController::class, 'store'])->name('ratings.store');
    });

    Route::get('/projects/{project}', [ProjectController::class, 'show'])
        ->whereNumber('project')->name('projects.show');

    Route::post('/projects/{project}/bids', [BidController::class, 'store'])
        ->middleware('role:developer')->name('bids.store');

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::delete('/projects/{project}', [AdminController::class, 'destroyProject'])->name('admin.projects.destroy');
    });
});

require __DIR__.'/auth.php';
