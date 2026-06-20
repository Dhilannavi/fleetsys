<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeaAnalysisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FleetOverviewController;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

// Auth routes
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// ─────────────────────────────────────────────────────────────────
// Routes untuk ADMIN & STAFF (semua user yang sudah login)
// ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin,staff'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // DEA Analysis (preserve existing route names)
    Route::get('/dea', [DeaAnalysisController::class, 'index'])->name('dea.index');
    Route::post('/dea/calculate', [DeaAnalysisController::class, 'calculate'])->name('dea.calculate');

    // DEA History
    Route::get('/dea/history', [DeaAnalysisController::class, 'history'])->name('dea.history');
    Route::get('/dea/history/{analysis}', [DeaAnalysisController::class, 'historyShow'])->name('dea.history.show');
    Route::get('/dea/history/{analysis}/export', [DeaAnalysisController::class, 'historyExport'])->name('dea.history.export');

    // Fleet Overview (export route BEFORE parameterized route)
    Route::get('/fleet-overview/export', [FleetOverviewController::class, 'export'])->name('fleet-overview.export');
    Route::get('/fleet-overview', [FleetOverviewController::class, 'index'])->name('fleet-overview.index');
    Route::get('/fleet-overview/{armada}', [FleetOverviewController::class, 'show'])->name('fleet-overview.show');

    // Data Master – bisa dilihat semua, tapi delete hanya admin (dikontrol di view)
    Route::resource('clients', \App\Http\Controllers\ClientController::class);
    Route::resource('contracts', \App\Http\Controllers\ContractController::class);
    Route::resource('drivers', \App\Http\Controllers\DriverController::class);
    Route::resource('armadas', \App\Http\Controllers\ArmadaController::class);

    // Delivery Orders – FULL CRUD untuk admin & staff
    Route::resource('delivery_orders', \App\Http\Controllers\DeliveryOrderController::class);

    // ── Maintenance – Master-Detail architecture ──────────────────
    // IMPORTANT: The custom 'armada' route MUST be registered BEFORE
    // the resource() call. If it were after, Laravel would match
    // /maintenances/{maintenance} first and pass 'armada' as the ID.
    Route::get(
        '/maintenances/armada/{armada_id}',
        [\App\Http\Controllers\MaintenanceController::class, 'showArmada']
    )->name('maintenances.armada');

    Route::resource('maintenances', \App\Http\Controllers\MaintenanceController::class);
});

// ─────────────────────────────────────────────────────────────────
// Routes KHUSUS ADMIN ONLY
// ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {

    // DEA History Delete – admin only
    Route::delete('/dea/history/{analysis}', [DeaAnalysisController::class, 'historyDestroy'])->name('dea.history.destroy');

    // Settings – hanya admin yang boleh kelola master data system
    Route::resource('maintenance_types', \App\Http\Controllers\MaintenanceTypeController::class);
    Route::resource('roles', \App\Http\Controllers\RoleController::class);
    Route::resource('app_users', \App\Http\Controllers\AppUserController::class);
});
