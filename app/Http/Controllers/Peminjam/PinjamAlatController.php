<?php

namespace App\Http\Controllers\peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PinjamAlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $activeKategori = $request->input('kategori', 'Semua');

        $query = Alat::with('kategori')->latest();

        if ($activeKategori !== 'Semua') {
            $query->whereHas('kategori', function($q) use ($activeKategori) {
                $q->where('nama_kategori', $activeKategori);
            });
        }

        $alats = $query->get();
        $kategoris = Kategori::all();

        return view('peminjam.pinjamalat', compact('alats', 'kategoris', 'activeKategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
        ]);

        $user = Auth::user();
        $alat = Alat::findOrFail($request->alat_id);

        // 2. Cek Stok
        if ($alat->stok_tersedia < 1) {
            return redirect()->back()->with('error', 'Maaf, stok alat ini sedang habis.');
        }

        // 3. Mulai Transaksi Database (Agar data konsisten)
        DB::beginTransaction();

        try {
            // Buat Data Peminjaman Header
            // Default: Pinjam hari ini, kembali besok (Bisa dikembangkan jadi input tanggal)
            $peminjaman = Peminjaman::create([
                'user_id' => $user->id,
                'tanggal_pinjam' => Carbon::now(),
                'tanggal_kembali' => Carbon::now()->addDay(), 
                'status' => 'menunggu', // Status awal menunggu persetujuan petugas
            ]);

            // Buat Detail Peminjaman
            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'alat_id' => $alat->id,
                'jumlah' => 1, // Default pinjam 1 unit per klik
            ]);

            // Kurangi Stok Alat
            $alat->decrement('stok_tersedia');

            DB::commit();

            return redirect()->route('pinjamalat.index')->with('success', 'Pengajuan peminjaman berhasil! Silakan tunggu konfirmasi petugas.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses peminjaman: ' . $e->getMessage());
        }
    }

    // Method lain biarkan kosong jika belum dipakai
    public function create() {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}