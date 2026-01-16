<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboard;
use App\Http\Controllers\Tenant\ComplaintController as TenantComplaintController;

/*
|--------------------------------------------------------------------------
| TENANT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:isTenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {

        // Dashboard Tenant
        Route::get('/dashboard', [TenantDashboard::class, 'index'])->name('dashboard');

        /*
        | Complaint Routes
        */
        Route::get('/complaints', [TenantComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [TenantComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [TenantComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{complaint}', [TenantComplaintController::class, 'show'])->name('complaints.show');
        Route::delete('/complaints/{complaint}/cancel', [TenantComplaintController::class, 'cancel'])->name('complaints.cancel');
    });
