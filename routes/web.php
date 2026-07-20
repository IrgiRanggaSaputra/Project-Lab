<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NetworkLogController;
use App\Http\Controllers\LabLogController;
use App\Http\Controllers\LokasiController;

// Auto-copy logo image if not copied yet
if (!file_exists(public_path('images/utb_kotak.png'))) {
    if (!is_dir(public_path('images'))) {
        @mkdir(public_path('images'), 0755, true);
    }
    if (file_exists(base_path('image.png'))) {
        @copy(base_path('image.png'), public_path('images/utb_kotak.png'));
    }
}

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    // Gather Network Stats
    $totalLogs = \App\Models\NetworkLog::count();
    $avgPing = \App\Models\NetworkLog::where('ping', '>', 0)->avg('ping');
    $avgDownload = \App\Models\NetworkLog::where('download', '>=', 0)->avg('download');
    $avgUpload = \App\Models\NetworkLog::where('upload', '>=', 0)->avg('upload');

    // Gather Lab Stats
    $labList = ['Lab 1', 'Lab 2', 'Lab 3'];
    $labHealthStats = [];

    foreach ($labList as $lab) {
        $latestLog = \App\Models\LabLog::where('lab_name', $lab)->latest('tanggal')->latest('created_at')->first();
        $devicesCount = \App\Models\LabDevice::where('lab_name', $lab)->count();

        if ($latestLog && !empty($latestLog->pc_data)) {
            $totalPc = count($latestLog->pc_data);
            $normalCount = 0;
            $brokenCount = 0;

            foreach ($latestLog->pc_data as $pcName => $components) {
                $isPcBroken = false;
                if (is_array($components)) {
                    foreach ($components as $comp => $status) {
                        if ($status === 'Broken') {
                            $isPcBroken = true;
                        }
                    }
                } else {
                    if ($components === 'Broken') {
                        $isPcBroken = true;
                    }
                }

                if ($isPcBroken) {
                    $brokenCount++;
                } else {
                    $normalCount++;
                }
            }

            $labHealthStats[$lab] = [
                'has_data' => true,
                'normal' => $normalCount,
                'broken' => $brokenCount,
                'total' => $totalPc,
                'percentage' => $totalPc > 0 ? round(($normalCount / $totalPc) * 100) : 100,
                'tanggal' => $latestLog->tanggal->format('d-m-Y')
            ];
        } else {
            $labHealthStats[$lab] = [
                'has_data' => false,
                'normal' => $devicesCount,
                'broken' => 0,
                'total' => $devicesCount,
                'percentage' => 100,
                'tanggal' => '-'
            ];
        }
    }

    return view('welcome', compact('totalLogs', 'avgPing', 'avgDownload', 'avgUpload', 'labHealthStats'));
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Network logs routes
    Route::get('/dashboard', [NetworkLogController::class, 'index'])->name('dashboard');
    Route::post('/network-logs', [NetworkLogController::class, 'store'])->name('network-logs.store');
    Route::put('/network-logs/{id}', [NetworkLogController::class, 'update'])->name('network-logs.update');
    Route::delete('/network-logs/{id}', [NetworkLogController::class, 'destroy'])->name('network-logs.destroy');
    Route::post('/network-logs/reset', [NetworkLogController::class, 'resetData'])->name('network-logs.reset');
    Route::get('/network-logs/export-csv', [NetworkLogController::class, 'exportCsv'])->name('network-logs.export-csv');
    Route::get('/network-logs/export-pdf', [NetworkLogController::class, 'exportPdf'])->name('network-logs.export-pdf');
    Route::post('/network-logs/bulk', [NetworkLogController::class, 'bulkAction'])->name('network-logs.bulk-action');

    // Lab Checklist routes
    Route::get('/lab-checklist', [LabLogController::class, 'index'])->name('lab-checklist.index');
    Route::post('/lab-checklist', [LabLogController::class, 'store'])->name('lab-checklist.store');
    Route::delete('/lab-checklist/{id}', [LabLogController::class, 'destroy'])->name('lab-checklist.destroy');
    Route::post('/lab-checklist/devices', [LabLogController::class, 'storeDevice'])->name('lab-checklist.store-device');
    Route::delete('/lab-checklist/devices/{id}', [LabLogController::class, 'destroyDevice'])->name('lab-checklist.destroy-device');

    // Locations routes
    Route::get('/locations', [LokasiController::class, 'index'])->name('locations.index');
    Route::post('/locations', [LokasiController::class, 'store'])->name('locations.store');
    Route::delete('/locations/{id}', [LokasiController::class, 'destroy'])->name('locations.destroy');

    // Days routes
    Route::get('/days', [\App\Http\Controllers\HariController::class, 'index'])->name('days.index');
    Route::post('/days', [\App\Http\Controllers\HariController::class, 'store'])->name('days.store');
    Route::put('/days/{id}', [\App\Http\Controllers\HariController::class, 'update'])->name('days.update');
    Route::delete('/days/{id}', [\App\Http\Controllers\HariController::class, 'destroy'])->name('days.destroy');

    // User CRUD routes (Admin only checks are inside UserController)
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
