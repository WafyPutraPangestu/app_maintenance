<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Technician\DashboardController as TechnicianDashboard;
use App\Http\Controllers\Technician\TaskController as TechnicianTaskController;

/*
|--------------------------------------------------------------------------
| TECHNICIAN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:isTechnician'])
    ->prefix('technician')
    ->name('technician.')
    ->group(function () {

        // Dashboard Technician
        Route::get('/dashboard', [TechnicianDashboard::class, 'index'])->name('dashboard');

        /*
        | Task Routes
        */
        Route::get('/tasks', [TechnicianTaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/{complaint}', [TechnicianTaskController::class, 'show'])->name('tasks.show');
        Route::post('/tasks/{complaint}/start', [TechnicianTaskController::class, 'start'])->name('tasks.start');
        Route::post('/tasks/{complaint}/complete', [TechnicianTaskController::class, 'complete'])->name('tasks.complete');

        /*
        | Task History
        */
        Route::get('/tasks-history', [TechnicianTaskController::class, 'history'])->name('tasks.history');

        /*
        | Toggle Availability
        */
        Route::post('/toggle-availability', [TechnicianTaskController::class, 'toggleAvailability'])
            ->name('toggle.availability');
    });
