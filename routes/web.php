<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'tenant') {
        return redirect()->route('tenant.dashboard');
    } elseif ($user->role === 'technician') {
        return redirect()->route('technician.dashboard');
    }

    return redirect('/');
})->name('dashboard');

require __DIR__.'/web/admin.php';
require __DIR__.'/web/teknisi.php';
require __DIR__.'/web/tenant.php';
require __DIR__.'/web/auth.php';