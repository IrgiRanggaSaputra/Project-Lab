<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $locations = Location::withCount('networkLogs')->get();
        return view('locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $request->validate([
            'nama_lokasi' => 'required|string|max:255|unique:lokasi,nama_lokasi',
        ], [
            'nama_lokasi.unique' => 'Nama lokasi sudah terdaftar.',
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
        ]);

        Location::create([
            'nama_lokasi' => $request->nama_lokasi,
        ]);

        return redirect()->back()->with('success', 'Lokasi baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        if (!\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $location = Location::findOrFail($id);
        $location->delete();

        return redirect()->back()->with('success', 'Lokasi berhasil dihapus!');
    }
}
