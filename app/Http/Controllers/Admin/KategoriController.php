<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function store(Request $request)
    {
        // Validasi: Wajib diisi, String, Maks 255 kar, dan HARUS UNIK di tabel kategoris
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori ini sudah ada, silakan gunakan nama lain.',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);
        
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        // Validasi Update: Unik, TAPI kecualikan ID kategori yang sedang diedit ini
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id,
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori ini sudah digunakan oleh data lain.',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);
        
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Opsional: Cek apakah kategori sedang dipakai oleh Alat sebelum dihapus (untuk keamanan data relasi)
        if($kategori->alats()->count() > 0) {
            return redirect()->route('kategori.index')->with('error', 'Gagal hapus! Kategori ini masih digunakan oleh Alat.');
        }

        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}