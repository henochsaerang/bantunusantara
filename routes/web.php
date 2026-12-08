<?php

use App\Http\Controllers\AuthController;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\CampaignDetail;
use App\Livewire\Home;
use App\Livewire\Volunteer\Dashboard as VolunteerDashboard;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/

Route::get('/', Home::class)->name('home');
Route::get('/kampanye/{campaign:slug}', CampaignDetail::class)->name('campaigns.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area Relawan (butuh login + role relawan/admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:relawan|admin'])
    ->get('/volunteer/dashboard', VolunteerDashboard::class)
    ->name('volunteer.dashboard');

/*
|--------------------------------------------------------------------------
| Area Moderator Admin (butuh login + role admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->get('/admin/dashboard', AdminDashboard::class)
    ->name('admin.dashboard');
