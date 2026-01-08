<?php

namespace App\Http\Controllers;

use App\Models\AlatMedis; // Pastikan kamu sudah buat Model AlatMedis
use Illuminate\Http\Request;

class AlatMedisController extends Controller
{
    /**
     * Menampilkan daftar alat medis.
     */
    public function index()
    {
        // Mengambil data alat medis, urut dari yang terbaru
        $data_alat = AlatMedis::orderBy('id','desc')->paginate(10);
        return view('alat_medis.index', compact('data_alat'));
    }

    /**
     * Form tambah alat medis.
     */
    public function create()
    {
        return view('alat_medis.create');
    }

    /**
     * Menyimpan data alat medis baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'    => 'required|string|max:255',
            'tipe'    => 'required|string|max:255',
            'lokasi'  => 'required|string|max:255',
            'kondisi' => 'required|string|max:100', // Contoh: Baik, Rusak, Perbaikan
        ]);

        AlatMedis::create($data);

        return redirect()->route('alat-medis.index')
            ->with('success', 'Data alat medis berhasil ditambahkan.');
    }

    /**
     * Form edit alat medis.
     */
    public function edit($id)
    {
        $alat = AlatMedis::findOrFail($id);
        return view('alat_medis.edit', compact('alat'));
    }

    /**
     * Update data alat medis.
     */
    public function update(Request $request, $id)
    {
        $alat = AlatMedis::findOrFail($id);

        $data = $request->validate([
            'nama'    => 'required|string|max:255',
            'tipe'    => 'required|string|max:255',
            'lokasi'  => 'required|string|max:255',
            'kondisi' => 'required|string|max:100',
        ]);

        $alat->update($data);

        return redirect()->route('alat-medis.index')
            ->with('success', 'Data alat medis berhasil diperbarui.');
    }

    /**
     * Menghapus data alat medis.
     */
    public function destroy($id)
    {
        $alat = AlatMedis::findOrFail($id);
        $alat->delete();

        return redirect()->route('alat-medis.index')
            ->with('success', 'Data alat medis berhasil dihapus.');
    }
}