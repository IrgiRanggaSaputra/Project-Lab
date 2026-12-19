<?php

namespace App\Http\Controllers;

use App\Models\LabLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LabLogController extends Controller
{
    // Lab checklist index page
    public function index(Request $request)
    {
        $labName = $request->get('lab_name', 'Lab 1');
        
        // Fetch historical lab checks
        $labLogs = LabLog::with('user')
            ->where('lab_name', $labName)
            ->latest('tanggal')
            ->latest('created_at')
            ->get();

        // Fetch dynamic devices for this lab
        $devices = \App\Models\LabDevice::where('lab_name', $labName)
            ->orderBy('device_name')
            ->get();

        $pcList = $devices->pluck('device_name')->toArray();

        // Compute health statistics for all labs to draw SVG health diagrams
        $labList = ['Lab 1', 'Lab 2', 'Lab 3'];
        $labHealthStats = [];

        foreach ($labList as $lab) {
            $latestLog = LabLog::where('lab_name', $lab)->latest('tanggal')->latest('created_at')->first();
            $devicesCount = \App\Models\LabDevice::where('lab_name', $lab)->count();

            if ($latestLog && !empty($latestLog->pc_data)) {
                $totalPc = count($latestLog->pc_data);
                $normalCount = 0;
                $brokenCount = 0;

                // Loop through the checklist data of each PC
                foreach ($latestLog->pc_data as $pcName => $components) {
                    $isPcBroken = false;
                    if (is_array($components)) {
                        foreach ($components as $comp => $status) {
                            if ($status === 'Broken') {
                                $isPcBroken = true;
                            }
                        }
                    } else {
                        // Fallback for old simple data string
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

        return view('lab-checklist', compact('labLogs', 'pcList', 'devices', 'labName', 'labHealthStats'));
    }

    // Save PC Lab check
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lab_name' => 'required|string|max:100',
            'pc_status' => 'required|array', // Structure: ["PC-01" => ["storage" => "Normal", ...], ...]
            'keterangan' => 'nullable|string',
        ], [
            'tanggal.required' => 'Tanggal pemeriksaan wajib diisi.',
            'lab_name.required' => 'Nama lab wajib dipilih.',
            'pc_status.required' => 'Data status PC wajib diisi.',
        ]);

        // Save batch checklist data
        LabLog::create([
            'tanggal' => $request->tanggal,
            'lab_name' => $request->lab_name,
            'pc_data' => $request->pc_status,
            'keterangan' => $request->keterangan,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('lab-checklist.index', ['lab_name' => $request->lab_name])
            ->with('success', 'Checklist lab berhasil disimpan!');
    }

    // Update repaired PC status in a lab checklist log
    public function markRepaired(Request $request, $id)
    {
        $request->validate([
            'pc_name' => 'required|string|max:100',
            'repaired_components' => 'required|array|min:1',
            'catatan_perbaikan' => 'nullable|string|max:500',
            'tanggal_perbaikan' => 'required|date',
        ], [
            'repaired_components.required' => 'Pilih minimal satu komponen yang sudah diperbaiki.',
            'tanggal_perbaikan.required' => 'Tanggal perbaikan wajib diisi.',
        ]);

        $log = LabLog::findOrFail($id);
        $pcData = $log->pc_data ?? [];
        $pcName = $request->pc_name;

        if (!isset($pcData[$pcName]) || !is_array($pcData[$pcName])) {
            return redirect()->back()->with('error', "Data PC {$pcName} tidak ditemukan pada laporan ini.");
        }

        foreach ($request->repaired_components as $component) {
            if (in_array($component, ['storage', 'kebersihan', 'keyboard_mouse', 'software'], true)) {
                $pcData[$pcName][$component] = 'Normal';
            }
        }

        $pcData[$pcName]['diperbaiki_pada'] = $request->tanggal_perbaikan;
        $pcData[$pcName]['catatan_perbaikan'] = trim((string) $request->catatan_perbaikan) ?: 'Sudah diperbaiki';
        $pcData[$pcName]['diperbaiki_oleh'] = Auth::user()->name;

        $log->pc_data = $pcData;
        $log->save();

        return redirect()->route('lab-checklist.index', ['lab_name' => $log->lab_name])
            ->with('success', "Status perbaikan {$pcName} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $log = LabLog::findOrFail($id);
        $labName = $log->lab_name;
        $log->delete();

        return redirect()->route('lab-checklist.index', ['lab_name' => $labName])
            ->with('success', 'Checklist lab berhasil dihapus!');
    }

    // Add device to lab CRUD
    public function storeDevice(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        $request->validate([
            'lab_name' => 'required|string|max:100',
            'device_name' => 'required|string|max:100',
        ], [
            'device_name.required' => 'Nama device PC wajib diisi.',
        ]);

        $name = trim($request->device_name);

        $exists = \App\Models\LabDevice::where('lab_name', $request->lab_name)
            ->where('device_name', $name)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Device dengan nama ini sudah terdaftar di lab.');
        }

        \App\Models\LabDevice::create([
            'lab_name' => $request->lab_name,
            'device_name' => $name,
        ]);

        return redirect()->back()->with('success', "Device $name berhasil ditambahkan!");
    }

    // Delete device from lab CRUD
    public function destroyDevice($id)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        $device = \App\Models\LabDevice::findOrFail($id);
        $name = $device->device_name;
        $device->delete();

        return redirect()->back()->with('success', "Device $name berhasil dihapus dari lab!");
    }
}
