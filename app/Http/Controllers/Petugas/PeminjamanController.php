<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // UPDATE: Menambahkan 'details.alat' agar detail barang bisa muncul di popup
        $peminjamans = Peminjaman::with(['user', 'details.alat'])->latest()->get();
        return view('petugas.data_peminjaman', compact('peminjamans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:dipinjam,ditolak,kembali,selesai',
        ]);

        $peminjaman = Peminjaman::with('details.alat')->findOrFail($id);
        $statusBaru = $request->status;

        // Logika konfirmasi peminjaman (Kurangi Stok)
        if ($statusBaru === 'dipinjam' && $peminjaman->status === 'menunggu') {
            try {
                DB::transaction(function () use ($peminjaman, $statusBaru) {
                    foreach ($peminjaman->details as $detail) {
                        $alat = $detail->alat;
                        if (!$alat || $alat->stok_tersedia < $detail->jumlah) {
                            throw new \Exception("Stok alat '{$alat->nama_alat}' tidak mencukupi.");
                        }
                        $alat->decrement('stok_tersedia', $detail->jumlah);
                    }
                    $peminjaman->update(['status' => $statusBaru]);
                });
                return redirect()->back()->with('success', 'Peminjaman disetujui. Stok alat telah dikurangi.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
            }
        }
        
        // Logika tolak
        elseif ($statusBaru === 'ditolak' && $peminjaman->status === 'menunggu') {
            $peminjaman->update(['status' => 'ditolak']);
            return redirect()->back()->with('success', 'Permintaan ditolak.');
        }

        $peminjaman->update(['status' => $statusBaru]);
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    // Method lain (biarkan kosong/default)
    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function destroy(string $id) {}
}