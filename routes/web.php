<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\JobApprovalController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// Employer routes
Route::middleware(['auth'])->group(function () {
 
        Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/my-jobs/applications', [ApplicationController::class, 'employerIndex'])
            ->name('applications.employer.index'
);

    // Candidate routes
    Route::middleware(['can:isCandidate'])->group(function () {
        Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    });

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware(['can:isAdmin'])->group(function () {
        Route::get('/jobs/pending', [JobApprovalController::class, 'index'])->name('jobs.pending');
        Route::post('/jobs/{job}/approve', [JobApprovalController::class, 'approve'])->name('jobs.approve');
        Route::post('/jobs/{job}/reject', [JobApprovalController::class, 'reject'])->name('jobs.reject');
    });

    // Dashboard for all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::get('/test-controller', [JobController::class, 'create']);
Route::get('/debug-jobs-create', function() {
    return 'Debug route works!';
});
// قبل require __DIR__.'/auth.php'

require __DIR__.'/auth.php';