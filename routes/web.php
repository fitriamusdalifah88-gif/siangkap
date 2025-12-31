<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArrivalController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   
    Route::get('/arrival/create', [ArrivalController::class, 'create'])->name('arrival.create');
    Route::post('/arrival/store', [ArrivalController::class, 'store'])->name('arrival.store');


    Route::post('/arrival/{id}/activity', [ActivityController::class, 'store'])->name('activity.store');
    Route::delete('/activity/{id}', [ActivityController::class, 'destroy'])->name('activity.destroy');

    Route::get('/arrival/{id}', [ArrivalController::class, 'show'])->name('arrival.show');
    Route::post('/arrival/{id}/approve', [ArrivalController::class, 'approve'])->name('arrival.approve');
    Route::post('/arrival/{id}/reject', [ArrivalController::class, 'reject'])->name('arrival.reject');
    Route::get('/arrival/{id}/print', [ArrivalController::class, 'downloadPdf'])->name('arrival.print');
    Route::get('/arrival/{id}/print-out', [ArrivalController::class, 'downloadClearanceOut'])->name('arrival.print_out');
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::get('/report/export', [ReportController::class, 'export'])->name('report.export');

    // Route untuk Menampilkan Form Edit
Route::get('/arrival/{id}/edit', [ArrivalController::class, 'edit'])->name('arrival.edit');

// Route untuk Proses Update ke Database
Route::put('/arrival/{id}', [ArrivalController::class, 'update'])->name('arrival.update');
});



require __DIR__.'/auth.php';
