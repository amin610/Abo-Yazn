<?php

use App\Http\Controllers\Staff\StaffAuthController;
use App\Livewire\Staff\CatalogManager;
use App\Livewire\Staff\InternalOrderCreator;
use App\Livewire\Staff\OrdersManager;
use App\Livewire\Staff\ReportsAnalytics;
use App\Livewire\Storefront\OrderTracker;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/track-order', OrderTracker::class)->name('orders.track');

// توجيه مسار login الافتراضي إلى صفحة دخول فريق العمل
Route::get('/login', function () {
    return redirect()->route('staff.login');
})->name('login');

Route::prefix('staff')->group(function () {
    Route::get('/login', [StaffAuthController::class, 'showLoginForm'])->name('staff.login');
    Route::post('/login', [StaffAuthController::class, 'login'])->name('staff.login.submit');
    Route::post('/logout', [StaffAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('staff.logout');

    Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
        Route::get('/dashboard', OrdersManager::class)->name('staff.dashboard');
        Route::get('/orders/create', InternalOrderCreator::class)->name('staff.orders.create');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/catalog', CatalogManager::class)->name('staff.catalog');
        Route::get('/reports', ReportsAnalytics::class)->name('staff.reports');
    });
});