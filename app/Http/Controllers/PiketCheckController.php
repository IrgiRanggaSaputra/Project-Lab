<?php

namespace App\Http\Controllers;

use App\Models\LabDevice;
use App\Models\PiketCheck;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PiketCheckController extends Controller
{
    /**
     * Tampilkan halaman piket pengecekan mingguan & bulanan.
     */
    public function index(Request $request)
    {
        $jenisFilter = $request->get('jenis', 'all');
        $labFilter = $request->get('lab_name', 'all');

        $labs = LabDevice::distinct()
            ->orderBy('lab_name')
            ->pluck('lab_name')
            ->toArray();

        if (empty($labs)) {
            $labs = ['Lab 1 (A101)', 'Lab 2 (B201)'];
        }

        $query = PiketCheck::with('user')->latest('tanggal')->latest('created_at');

        if (in_array($jenisFilter, ['mingguan', 'bulanan'], true)) {
            $query->where('jenis_piket', $jenisFilter);
        }

        if ($labFilter !== 'all' && $labFilter !== '') {
            $query->where('lab_name', $labFilter);
        }

        $piketLogs = $query->get();

        $stats = [
            'total_mingguan' => PiketCheck::where('jenis_piket', 'mingguan')->count(),
            'total_bulanan' => PiketCheck::where('jenis_piket', 'bulanan')->count(),
            'selesai' => PiketCheck::where('status', 'Selesai')->count(),
            'tindak_lanjut' => PiketCheck::where('status', 'Perlu Tindak Lanjut')->count(),
        ];

        return view('piket-check', compact('piketLogs', 'labs', 'jenisFilter', 'labFilter', 'stats'));
    }

    /**
     * Simpan laporan piket pengecekan mingguan / bulanan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lab_name' => 'required|string|max:100',
            'jenis_piket' => 'required|in:mingguan,bulanan',
            'keterangan' => 'nullable|string',
        ], [
            'tanggal.required' => 'Tanggal piket wajib diisi.',
            'lab_name.required' => 'Nama lab wajib dipilih.',
            'jenis_piket.required' => 'Jenis piket wajib dipilih.',
        ]);

        if ($request->jenis_piket === 'mingguan') {
            $checklistData = [
                'kebersihan_perangkat' => $request->boolean('kebersihan_perangkat'),
                'perekabelan' => $request->boolean('perekabelan'),
            ];
        } else {
            $checklistData = [
                'cek_storage' => $request->boolean('cek_storage'),
                'hapus_game' => $request->boolean('hapus_game'),
            ];
        }

        $allChecked = !in_array(false, $checklistData, true);
        $status = $allChecked ? 'Selesai' : 'Perlu Tindak Lanjut';

        $daysMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $hari = $daysMap[Carbon::parse($request->tanggal)->dayOfWeek] ?? '-';

        PiketCheck::create([
            'tanggal' => $request->tanggal,
            'hari' => $hari,
            'lab_name' => $request->lab_name,
            'jenis_piket' => $request->jenis_piket,
            'checklist_data' => $checklistData,
            'status' => $status,
            'keterangan' => $request->keterangan,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('piket.index')
            ->with('success', 'Laporan piket pengecekan berhasil disimpan!');
    }

    /**
     * Hapus riwayat piket (Admin only).
     */
    public function destroy($id)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        PiketCheck::findOrFail($id)->delete();

        return redirect()->route('piket.index')
            ->with('success', 'Laporan piket berhasil dihapus!');
    }
}
