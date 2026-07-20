<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\NetworkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NetworkLogController extends Controller
{
    // Dashboard page
    public function index(Request $request)
    {
        $locations = Location::orderBy('nama_lokasi')->get();
        
        // Self-healing migration check for hari table
        if (!\Illuminate\Support\Facades\Schema::hasTable('hari')) {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        }

        // Self-healing seed check
        if (\App\Models\Hari::count() === 0) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\Seeders\HariSeeder', '--force' => true]);
        }

        $days = \App\Models\Hari::orderBy('id')->get();

        // Base Query
        $query = NetworkLog::with('location');

        // Apply filters
        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('tanggal', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('tanggal', '<=', $request->end_date);
        }

        $logs = $query->latest('created_at')->get();

        // Calculate KPI Averages (excluding null speeds/pings)
        $totalLogs = $logs->count();
        $avgPing = $logs->where('ping', '>', 0)->avg('ping');
        $avgDownload = $logs->where('download', '>=', 0)->avg('download');
        $avgUpload = $logs->where('upload', '>=', 0)->avg('upload');

        // Count status rates
        $excellentCount = $logs->where('status', 'Excellent')->count();
        $goodCount = $logs->where('status', 'Good')->count();
        $badCount = $logs->where('status', 'Bad')->count();

        // Group active logs by day category (SENIN, SELASA, RABU, etc.)
        $groupedLogs = $logs->groupBy('hari_group');

        // Render dashboard
        return view('dashboard', compact(
            'locations', 'logs', 'groupedLogs', 'totalLogs',
            'avgPing', 'avgDownload', 'avgUpload',
            'excellentCount', 'goodCount', 'badCount', 'days'
        ));
    }

    // Save connection log
    public function store(Request $request)
    {
        // Fetch valid days from database for dynamic validation
        $daysList = \App\Models\Hari::all();
        $validHariGroups = $daysList->map(fn($d) => strtoupper($d->nama_hari))->toArray();
        $validHari = $daysList->pluck('nama_hari')->toArray();

        $request->validate([
            'lokasi_id' => 'required|exists:lokasi,id',
            'hari_group' => 'required|string|in:' . implode(',', $validHariGroups),
            'hari' => 'required|string|in:' . implode(',', $validHari),
            'tanggal' => 'nullable|date',
            'ping' => 'nullable|numeric|min:0',
            'download' => 'nullable|numeric|min:0',
            'upload' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:AUTO,Excellent,Good,Bad',
            'keterangan' => 'nullable|string',
        ], [
            'lokasi_id.required' => 'Lokasi harus dipilih.',
            'hari_group.required' => 'Siklus hari wajib diisi.',
            'hari_group.in' => 'Siklus hari tidak valid.',
            'hari.required' => 'Hari pengujian wajib diisi.',
            'hari.in' => 'Hari pengujian tidak valid.',
            'ping.numeric' => 'Nilai ping harus berupa angka.',
            'download.numeric' => 'Nilai download harus berupa angka.',
            'upload.numeric' => 'Nilai upload harus berupa angka.',
        ]);

        $ping = $request->filled('ping') ? (double)$request->ping : null;
        $download = $request->filled('download') ? (double)$request->download : null;
        $upload = $request->filled('upload') ? (double)$request->upload : null;

        // Auto Status logic
        $status = $request->status;
        if ($status === 'AUTO') {
            if ($ping !== null) {
                if ($ping <= 40) {
                    $status = 'Excellent';
                } elseif ($ping <= 65) {
                    $status = 'Good';
                } else {
                    $status = 'Bad'; // Ping > 65ms
                }
            } else {
                // Fallback connection checks if ping is null
                if ($download !== null) {
                    if ($download >= 20) {
                        $status = 'Excellent';
                    } elseif ($download < 3) {
                        $status = 'Bad';
                    } else {
                        $status = 'Good';
                    }
                } else {
                    $status = 'Excellent';
                }
            }
        }

        NetworkLog::create([
            'lokasi_id' => $request->lokasi_id,
            'hari_group' => $request->hari_group,
            'tanggal' => $request->tanggal,
            'hari' => $request->hari,
            'status' => $status,
            'ping' => $ping,
            'download' => $download,
            'upload' => $upload,
            'keterangan' => $request->keterangan,
        ]);

        // Save selected day values to session for persistence
        session([
            'last_hari_group' => $request->hari_group,
            'last_hari' => $request->hari,
        ]);

        return redirect()->route('dashboard')->with('success', 'Log jaringan berhasil ditambahkan!');
    }

    // Update connection log
    public function update(Request $request, $id)
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        // Fetch valid days from database for dynamic validation
        $daysList = \App\Models\Hari::all();
        $validHariGroups = $daysList->map(fn($d) => strtoupper($d->nama_hari))->toArray();
        $validHari = $daysList->pluck('nama_hari')->toArray();

        $request->validate([
            'lokasi_id' => 'required|exists:lokasi,id',
            'hari_group' => 'required|string|in:' . implode(',', $validHariGroups),
            'hari' => 'required|string|in:' . implode(',', $validHari),
            'tanggal' => 'nullable|date',
            'ping' => 'nullable|numeric|min:0',
            'download' => 'nullable|numeric|min:0',
            'upload' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:AUTO,Excellent,Good,Bad',
            'keterangan' => 'nullable|string',
        ], [
            'lokasi_id.required' => 'Lokasi harus dipilih.',
            'hari_group.required' => 'Siklus hari wajib diisi.',
            'hari_group.in' => 'Siklus hari tidak valid.',
            'hari.required' => 'Hari pengujian wajib diisi.',
            'hari.in' => 'Hari pengujian tidak valid.',
            'ping.numeric' => 'Nilai ping harus berupa angka.',
            'download.numeric' => 'Nilai download harus berupa angka.',
            'upload.numeric' => 'Nilai upload harus berupa angka.',
        ]);

        $log = NetworkLog::findOrFail($id);

        $ping = $request->filled('ping') ? (double)$request->ping : null;
        $download = $request->filled('download') ? (double)$request->download : null;
        $upload = $request->filled('upload') ? (double)$request->upload : null;

        $status = $request->status;
        if ($status === 'AUTO') {
            if ($ping !== null) {
                if ($ping <= 40) {
                    $status = 'Excellent';
                } elseif ($ping <= 65) {
                    $status = 'Good';
                } else {
                    $status = 'Bad'; // Ping > 65ms
                }
            } else {
                if ($download !== null) {
                    if ($download >= 20) {
                        $status = 'Excellent';
                    } elseif ($download < 3) {
                        $status = 'Bad';
                    } else {
                        $status = 'Good';
                    }
                } else {
                    $status = 'Excellent';
                }
            }
        }

        $log->update([
            'lokasi_id' => $request->lokasi_id,
            'hari_group' => $request->hari_group,
            'tanggal' => $request->tanggal,
            'hari' => $request->hari,
            'status' => $status,
            'ping' => $ping,
            'download' => $download,
            'upload' => $upload,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('dashboard')->with('success', 'Log jaringan berhasil diperbarui!');
    }

    // Delete connection log
    public function destroy($id)
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $log = NetworkLog::findOrFail($id);
        $log->delete();

        return redirect()->route('dashboard')->with('success', 'Log jaringan berhasil dihapus!');
    }

    // Reset logs to original seed logs
    public function resetData()
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        // Truncate network logs table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        NetworkLog::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Run NetworkLogSeeder
        $seeder = new \Database\Seeders\NetworkLogSeeder();
        $seeder->run();

        return redirect()->route('dashboard')->with('success', 'Data log jaringan disetel ulang ke default!');
    }

    // Export logs database to CSV format
    public function exportCsv(Request $request)
    {
        $query = NetworkLog::with('location');

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $logs = $query->get();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=Network_Logs_" . date('Y-m-d') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Siklus Hari', 'Tanggal', 'Hari', 'Lantai / Lokasi', 'Status', 'Ping (ms)', 'Download (Mbps)', 'Upload (Mbps)', 'Keterangan'];

        $callback = function() use($logs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->hari_group,
                    $log->tanggal ? $log->tanggal->format('Y-m-d') : '-',
                    $log->hari,
                    $log->location ? $log->location->nama_lokasi : '-',
                    $log->status,
                    $log->ping !== null ? $log->ping : '-',
                    $log->download !== null ? $log->download : '-',
                    $log->upload !== null ? $log->upload : '-',
                    $log->keterangan ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $query = NetworkLog::with('location');

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $logs = $query->orderBy('tanggal', 'desc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.network-logs', compact('logs'));
        return $pdf->download('Network_Logs_' . date('Y-m-d') . '.pdf');
    }

    public function bulkAction(Request $request)
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:log_jaringan,id',
            'action' => 'required|string',
        ]);

        $ids = $request->ids;
        $action = $request->action;

        if ($action === 'delete') {
            NetworkLog::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Log jaringan terpilih berhasil dihapus!');
        }

        if (str_starts_with($action, 'status_')) {
            $status = str_replace('status_', '', $action);
            if (in_array($status, ['Excellent', 'Good', 'Bad'])) {
                NetworkLog::whereIn('id', $ids)->update(['status' => $status]);
                return redirect()->back()->with('success', 'Status log terpilih berhasil diperbarui!');
            }
        }

        return redirect()->back()->with('error', 'Aksi massal tidak valid.');
    }
}
