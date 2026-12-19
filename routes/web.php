<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NetworkLogController;
use App\Http\Controllers\LabLogController;
use App\Http\Controllers\PiketCheckController;
use App\Http\Controllers\LokasiController;

// Auto-copy logo image and favicon if not copied yet
if (!file_exists(public_path('images/utb_kotak.png'))) {
    if (!is_dir(public_path('images'))) {
        @mkdir(public_path('images'), 0755, true);
    }
    if (file_exists(base_path('image.png'))) {
        @copy(base_path('image.png'), public_path('images/utb_kotak.png'));
    }
}
if (file_exists(public_path('images/utb_kotak.png'))) {
    @copy(public_path('images/utb_kotak.png'), public_path('favicon.ico'));
}

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    // Auto-seed days if needed
    if (\Illuminate\Support\Facades\Schema::hasTable('hari') && \App\Models\Hari::count() === 0) {
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\Seeders\HariSeeder', '--force' => true]);
    }

    // Days & Months mapping in Indonesian
    $daysMap = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];
    $monthsIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $todayDayOfWeek = now()->dayOfWeek;
    $todayDayName = $daysMap[$todayDayOfWeek] ?? now()->format('l');
    $todayGroup = strtoupper($todayDayName);
    $todayDate = now()->format('Y-m-d');
    $todayFormatted = now()->format('d') . ' ' . ($monthsIndo[(int)now()->format('m')] ?? now()->format('F')) . ' ' . now()->format('Y');

    // Overall stats
    $totalLogs = \App\Models\NetworkLog::count();
    $avgPing = \App\Models\NetworkLog::where('ping_ms', '>', 0)->avg('ping_ms');
    $avgDownload = \App\Models\NetworkLog::where('download_speed', '>=', 0)->avg('download_speed');
    $avgUpload = \App\Models\NetworkLog::where('upload_speed', '>=', 0)->avg('upload_speed');

    // Query logs SPECIFICALLY for today / current day of week (e.g. Sabtu)
    $todayLogs = \App\Models\NetworkLog::with('location')->where(function ($q) use ($todayDate, $todayDayName, $todayGroup) {
        $q->whereDate('tanggal', $todayDate)
          ->orWhere('hari_group', $todayGroup)
          ->orWhere('hari_group', $todayDayName)
          ->orWhere('hari', $todayDayName)
          ->orWhere('hari', $todayGroup);
    })->latest('created_at')->get();

    $todayLogCount = $todayLogs->count();
    $todayAvgPing = $todayLogCount > 0 ? $todayLogs->where('ping_ms', '>', 0)->avg('ping_ms') : null;
    $todayAvgDownload = $todayLogCount > 0 ? $todayLogs->where('download_speed', '>=', 0)->avg('download_speed') : null;
    $todayAvgUpload = $todayLogCount > 0 ? $todayLogs->where('upload_speed', '>=', 0)->avg('upload_speed') : null;

    $todayExcellent = $todayLogs->where('status', 'Excellent')->count();
    $todayGood = $todayLogs->where('status', 'Good')->count();
    $todayBad = $todayLogs->where('status', 'Bad')->count();
    $todayStatus = $todayAvgPing !== null ? ($todayAvgPing <= 40 ? 'Excellent' : ($todayAvgPing <= 65 ? 'Good' : 'Bad')) : null;

    // Latest overall log if today has no input (for reference footnote)
    $lastNetworkLog = \App\Models\NetworkLog::latest('tanggal')->latest('created_at')->first();
    $lastNetworkLogInfo = null;
    if ($lastNetworkLog) {
        $lastNetworkLogInfo = [
            'hari' => $lastNetworkLog->hari ?: ($lastNetworkLog->hari_group ?: '-'),
            'tanggal' => $lastNetworkLog->tanggal ? \Carbon\Carbon::parse($lastNetworkLog->tanggal)->format('d-m-Y') : '-'
        ];
    }

    $todayNetwork = [
        'hari' => $todayDayName,
        'tanggal' => $todayFormatted,
        'has_data' => $todayLogCount > 0,
        'count' => $todayLogCount,
        'avg_ping' => $todayAvgPing !== null ? round($todayAvgPing, 1) : null,
        'avg_download' => $todayAvgDownload !== null ? round($todayAvgDownload, 1) : null,
        'avg_upload' => $todayAvgUpload !== null ? round($todayAvgUpload, 1) : null,
        'excellent' => $todayExcellent,
        'good' => $todayGood,
        'bad' => $todayBad,
        'status' => $todayStatus,
        'logs' => $todayLogs->take(4),
        'last_input' => $lastNetworkLogInfo
    ];

    // Day translation mapping for Lab Logs
    $dayNamesIndo = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];

    // Gather Lab Stats
    $labList = ['Lab 1', 'Lab 2', 'Lab 3'];
    $labHealthStats = [];

    foreach ($labList as $lab) {
        $latestLog = \App\Models\LabLog::with('user')->where('lab_name', $lab)->latest('tanggal')->latest('created_at')->first();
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

            $logDate = $latestLog->tanggal ? \Carbon\Carbon::parse($latestLog->tanggal)->format('Y-m-d') : null;
            $isToday = $logDate === $todayDate;
            $formattedDate = $latestLog->tanggal ? \Carbon\Carbon::parse($latestLog->tanggal)->format('d-m-Y') : '-';
            $dayEnglish = $latestLog->tanggal ? \Carbon\Carbon::parse($latestLog->tanggal)->format('l') : '';
            $hariName = $dayNamesIndo[$dayEnglish] ?? '-';

            $labHealthStats[$lab] = [
                'has_data' => true,
                'is_today' => $isToday,
                'normal' => $normalCount,
                'broken' => $brokenCount,
                'total' => $totalPc,
                'percentage' => $totalPc > 0 ? round(($normalCount / $totalPc) * 100) : 100,
                'tanggal' => $formattedDate,
                'hari' => $hariName,
                'pemeriksa' => $latestLog->user ? $latestLog->user->name : 'Staff IT',
                'keterangan' => $latestLog->keterangan ?: 'Semua unit telah diperiksa'
            ];
        } else {
            $labHealthStats[$lab] = [
                'has_data' => false,
                'is_today' => false,
                'normal' => $devicesCount ?: 0,
                'broken' => 0,
                'total' => $devicesCount ?: 0,
                'percentage' => 100,
                'tanggal' => '-',
                'hari' => '-',
                'pemeriksa' => '-',
                'keterangan' => 'Belum ada input pengecekan'
            ];
        }
    }

    return view('welcome', compact(
        'totalLogs',
        'avgPing',
        'avgDownload',
        'avgUpload',
        'todayNetwork',
        'labHealthStats'
    ));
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
    Route::patch('/lab-checklist/{id}/repair', [LabLogController::class, 'markRepaired'])->name('lab-checklist.repair');
    Route::delete('/lab-checklist/{id}', [LabLogController::class, 'destroy'])->name('lab-checklist.destroy');
    Route::post('/lab-checklist/devices', [LabLogController::class, 'storeDevice'])->name('lab-checklist.store-device');
    Route::delete('/lab-checklist/devices/{id}', [LabLogController::class, 'destroyDevice'])->name('lab-checklist.destroy-device');

    // Piket Pengecekan Mingguan & Bulanan routes
    Route::get('/piket-pengecekan', [PiketCheckController::class, 'index'])->name('piket.index');
    Route::post('/piket-pengecekan', [PiketCheckController::class, 'store'])->name('piket.store');
    Route::delete('/piket-pengecekan/{id}', [PiketCheckController::class, 'destroy'])->name('piket.destroy');

    // Locations routes
    Route::get('/locations', [LokasiController::class, 'index'])->name('locations.index');
    Route::post('/locations', [LokasiController::class, 'store'])->name('locations.store');
    Route::delete('/locations/{id}', [LokasiController::class, 'destroy'])->name('locations.destroy');
    Route::post('/locations/sync-paste', [LokasiController::class, 'syncRuijiePaste'])->name('locations.sync-paste');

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
