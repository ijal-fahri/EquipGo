<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Ambil data peminjaman yang statusnya 'dipinjam' atau 'telat' (Belum dikembalikan)
        // Ini yang akan dipantau oleh petugas
        $sedang_dipinjam = Peminjaman::with(['user', 'details.alat'])
            ->whereIn('status', ['dipinjam', 'telat'])
            ->orderBy('tanggal_kembali', 'asc') // Urutkan berdasarkan tenggat waktu terdekat
            ->get();

        // 2. Ambil data riwayat pengembalian (yang sudah selesai)
        $riwayat_pengembalian = Pengembalian::with('peminjaman.user')
            ->latest()
            ->get();

        return view('petugas.data_pengembalian', compact('sedang_dipinjam', 'riwayat_pengembalian'));
    }

    /**
     * Store a newly created resource in storage.
     * Fungsi ini menangani proses "Terima Pengembalian"
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamen,id',
            'kondisi_alat' => 'required|in:baik,rusak,hilang',
            'denda' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // Ambil data peminjaman
                $peminjaman = Peminjaman::with('details.alat')->findOrFail($request->peminjaman_id);

                // 1. Simpan data ke tabel pengembalians
                Pengembalian::create([
                    'peminjaman_id' => $peminjaman->id,
                    'tanggal_kembali_aktual' => now(), // Waktu saat ini
                    'kondisi_alat' => $request->kondisi_alat,
                    'denda' => $request->denda ?? 0,
                ]);

                // 2. Update status peminjaman jadi 'kembali'
                $peminjaman->update(['status' => 'kembali']);

                // 3. Kembalikan Stok Alat (Looping setiap item yang dipinjam)
                // Hanya kembalikan stok jika barangnya tidak hilang
                if ($request->kondisi_alat !== 'hilang') {
                    foreach ($peminjaman->details as $detail) {
                        $alat = $detail->alat;
                        if ($alat) {
                            $alat->increment('stok_tersedia', $detail->jumlah);
                        }
                    }
                }
            });

            return redirect()->back()->with('success', 'Pengembalian berhasil diproses. Stok alat telah diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Method default lainnya biarkan kosong/sesuai kebutuhan
    public function create() {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}