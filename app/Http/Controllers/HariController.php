<?php

namespace App\Http\Controllers;

use App\Models\Hari;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;

class HariController extends Controller
{
    // List all days (Admin only)
    public function index()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        // Self-healing migration check
        if (!Schema::hasTable('hari')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        // Self-healing seed check
        if (Hari::count() === 0) {
            Artisan::call('db:seed', ['--class' => 'Database\Seeders\HariSeeder', '--force' => true]);
        }

        $days = Hari::orderBy('id')->get();
        return view('days.index', compact('days'));
    }

    // Add new day preset
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        $request->validate([
            'nama_hari' => 'required|string|max:255|unique:hari,nama_hari',
        ], [
            'nama_hari.required' => 'Nama hari wajib diisi.',
            'nama_hari.unique' => 'Nama hari sudah terdaftar.',
        ]);

        Hari::create([
            'nama_hari' => $request->nama_hari,
        ]);

        return redirect()->route('days.index')->with('success', 'Hari baru berhasil ditambahkan!');
    }

    // Update day preset
    public function update(Request $request, $id)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        $day = Hari::findOrFail($id);

        $request->validate([
            'nama_hari' => ['required', 'string', 'max:255', Rule::unique('hari')->ignore($day->id)],
        ], [
            'nama_hari.required' => 'Nama hari wajib diisi.',
            'nama_hari.unique' => 'Nama hari sudah terdaftar.',
        ]);

        $day->update([
            'nama_hari' => $request->nama_hari,
        ]);

        return redirect()->route('days.index')->with('success', 'Hari berhasil diperbarui!');
    }

    // Delete day preset
    public function destroy($id)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }

        $day = Hari::findOrFail($id);
        $day->delete();

        return redirect()->route('days.index')->with('success', 'Hari berhasil dihapus!');
    }
}
