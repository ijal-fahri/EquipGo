<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategori')->get();
        $kategoris = Kategori::all();
        return view('admin.alat', compact('alats', 'kategoris'));
    }

    public function store(Request $request)
    {
        // Validasi Tambah: Nama alat harus unik di tabel 'alats'
        $request->validate([
            'nama_alat'     => 'required|string|max:255|unique:alats,nama_alat',
            'kategori_id'   => 'required|exists:kategoris,id', 
            'foto_alat'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi'     => 'nullable|string',
            'harga_sewa'    => 'required|numeric|min:0',
            'stok_total'    => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0|lte:stok_total', 
        ], [
            'nama_alat.unique' => 'Nama alat ini sudah ada, mohon gunakan nama lain (misal: tambahkan merk/tipe).',
            'stok_tersedia.lte' => 'Stok tersedia tidak boleh lebih besar dari total stok.',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_alat')) {
            $path = $request->file('foto_alat')->store('alat', 'public');
            $data['foto_alat'] = $path;
        }

        Alat::create($data);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function update(Request $request, Alat $alat)
    {
        // Validasi Edit: Nama alat unik, TAPI abaikan ID alat yang sedang diedit ini
        $request->validate([
            'nama_alat'     => 'required|string|max:255|unique:alats,nama_alat,' . $alat->id,
            'kategori_id'   => 'required|exists:kategoris,id', 
            'foto_alat'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi'     => 'nullable|string',
            'harga_sewa'    => 'required|numeric|min:0',
            'stok_total'    => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0|lte:stok_total', 
        ], [
            'nama_alat.unique' => 'Nama alat ini sudah digunakan oleh data lain.',
            'stok_tersedia.lte' => 'Stok tersedia tidak boleh lebih besar dari total stok.',
        ]);

        $data = $request->all();
        
        if ($request->hasFile('foto_alat')) {
            // Hapus foto lama jika ada
            if ($alat->foto_alat) {
                Storage::disk('public')->delete($alat->foto_alat);
            }
            $path = $request->file('foto_alat')->store('alat', 'public');
            $data['foto_alat'] = $path;
        }
        
        $alat->update($data);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        if ($alat->foto_alat) {
            Storage::disk('public')->delete($alat->foto_alat);
        }

        $alat->delete();
        return redirect()->route('alat.index')->with('success', 'Alat dan fotonya berhasil dihapus.');
    }
}