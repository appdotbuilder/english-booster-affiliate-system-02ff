<?php

use App\Http\Controllers\AffiliateCommissionController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\AffiliateReferralController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ReferralCodeController;
use App\Http\Controllers\StudentEnrollmentController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AffiliateMiddleware;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

// Public enrollment route (for referral links)
Route::get('/enroll', [StudentEnrollmentController::class, 'create'])->name('enroll');
Route::post('/enroll', [StudentEnrollmentController::class, 'store'])->name('enroll.store');

Route::middleware(['auth', 'verified'])->group(function () {
    // Main dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Affiliate application routes
    Route::get('/affiliate/apply', [AffiliateController::class, 'create'])->name('affiliates.create');
    Route::post('/affiliate/apply', [AffiliateController::class, 'store'])->name('affiliates.store');

    // Routes for approved affiliates
    Route::middleware(AffiliateMiddleware::class)->group(function () {
        // Referral codes management
        Route::resource('referral-codes', ReferralCodeController::class)->except(['show']);
        
        // Affiliate's own enrollments and commissions
        Route::get('/my-referrals', [AffiliateReferralController::class, 'index'])->name('my-referrals');
        Route::get('/my-commissions', [AffiliateCommissionController::class, 'index'])->name('my-commissions');
    });

    // Admin only routes
    Route::middleware(AdminMiddleware::class)->group(function () {
        // Affiliate management
        Route::resource('affiliates', AffiliateController::class)->except(['create', 'store']);

        // Program management
        Route::resource('programs', ProgramController::class);

        // Enrollment management
        Route::resource('enrollments', StudentEnrollmentController::class)->except(['create', 'store']);

        // Commission management
        Route::resource('commissions', CommissionController::class)->only(['index', 'show', 'update']);

        // Reports
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';