
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Protected dashboard
Route::get('/dashboard', function () {

    $user = auth()->user();

    $totalEquipment = $user->equipment()->count();

    $availableEquipment = $user->equipment()
        ->where('availability_status', 'Available')
        ->count();

    $unavailableEquipment = $user->equipment()
        ->where('availability_status', 'Unavailable')
        ->count();

    $totalCategories = $user->equipment()
        ->distinct()
        ->count('category');

    $recentEquipment = $user->equipment()
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalEquipment',
        'availableEquipment',
        'unavailableEquipment',
        'totalCategories',
        'recentEquipment'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

// Equipment CRUD routes
Route::middleware(['auth'])->group(function () {
    Route::resource('equipment', EquipmentController::class);

    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

    Route::get('/reports/pdf', [ReportController::class, 'exportPDF'])
    ->name('reports.pdf');

    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])
    ->name('reports.excel');
});

// Breeze authentication routes
require __DIR__.'/auth.php';
