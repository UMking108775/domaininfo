<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DomainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DomainController::class, 'index'])->name('home');

// Public domain checker route
Route::get('/checker', [DomainController::class, 'index'])->name('domains.checker');

Route::get('/dashboard', function () {
    return redirect()->route('domains.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Domain routes - protected by authentication
    Route::get('/domains', [DomainController::class, 'domainsList'])->name('domains.index');
    Route::post('/domains', [DomainController::class, 'store'])->name('domains.store');
    Route::get('/domains/{domain}/details', [DomainController::class, 'getDomainDetails'])->name('domains.details');
    Route::post('/domains/{domain}/refresh', [DomainController::class, 'refresh'])->name('domains.refresh');
    Route::delete('/domains/{domain}', [DomainController::class, 'destroy'])->name('domains.destroy');
});

// Domain alerts route - protected by authentication
Route::post('/domains/{domain}/alerts', [DomainController::class, 'updateAlerts'])->name('domains.update-alerts')->middleware('auth');

// Test route to check if the issue is with the route definition
Route::get('/test-alerts', function() {
    return response()->json(['message' => 'Test route works']);
})->name('test.alerts');

// Public domain checking route
Route::post('/domains/check', [DomainController::class, 'checkDomain'])->name('domains.check');

// Save pending domain route (for authenticated users)
Route::post('/domains/save-pending', [DomainController::class, 'savePendingDomain'])->name('domains.save-pending')->middleware('auth');

// Article routes
Route::get('/articles/domain-management', [DomainController::class, 'domainManagementArticle'])->name('articles.domain-management');
Route::get('/articles/whois-guide', [DomainController::class, 'whoisGuideArticle'])->name('articles.whois-guide');

require __DIR__.'/auth.php';
