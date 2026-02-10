<?php

namespace App\Http\Controllers\peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KeranjangController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('peminjam.keranjang', compact('cart'));
    }

    // Menambah item ke keranjang via AJAX
    public function tambah(Request $request)
    {
        $alat = Alat::findOrFail($request->alat_id);
        
        if ($alat->stok_tersedia < 1) {
            return response()->json(['status' => 'error', 'message' => 'Stok alat ini habis!']);
        }

        $cart = session()->get('cart', []);

        // Jika item sudah ada di keranjang, cek apakah stok cukup jika ditambah 1
        if(isset($cart[$alat->id])) {
            if ($cart[$alat->id]['jumlah'] + 1 > $alat->stok_tersedia) {
                return response()->json(['status' => 'error', 'message' => 'Stok tidak mencukupi untuk menambah jumlah!']);
            }
            $cart[$alat->id]['jumlah']++;
        } else {
            // Jika item belum ada, masukkan data baru
            $cart[$alat->id] = [
                "id" => $alat->id,
                "nama_alat" => $alat->nama_alat,
                "jumlah" => 1,
                "harga_sewa" => $alat->harga_sewa,
                "foto_alat" => $alat->foto_alat,
                "max_stok" => $alat->stok_tersedia 
            ];
        }

        session()->put('cart', $cart);
        
        $totalItem = count($cart);

        return response()->json([
            'status' => 'success', 
            'message' => 'Berhasil masuk keranjang!', 
            'totalItem' => $totalItem
        ]);
    }

    // Hapus item dari keranjang
    public function hapus(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Item dihapus dari keranjang');
        }
    }

    // Proses Checkout (Simpan ke Database)
    public function checkout()
    {
        $cart = session()->get('cart');

        if (!$cart || count($cart) == 0) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();
        try {
            // 1. Buat Header Peminjaman (Satu transaksi untuk banyak barang)
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'tanggal_pinjam' => Carbon::now(),
                'tanggal_kembali' => Carbon::now()->addDay(), // Default 1 hari
                'status' => 'menunggu',
            ]);

            // 2. Loop setiap item di keranjang
            foreach ($cart as $id => $details) {
                $alat = Alat::findOrFail($id);

                // Validasi Stok Terakhir (Penting jika stok berubah saat user browsing)
                if ($alat->stok_tersedia < $details['jumlah']) {
                    throw new \Exception("Stok '{$alat->nama_alat}' tidak mencukupi saat checkout.");
                }

                // Buat Detail Peminjaman
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'alat_id' => $id,
                    'jumlah' => $details['jumlah'],
                ]);

                // Kurangi Stok Alat
                $alat->decrement('stok_tersedia', $details['jumlah']);
            }

            // 3. Kosongkan Keranjang & Commit Transaksi
            session()->forget('cart');
            DB::commit();

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan! Silakan tunggu konfirmasi petugas.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal checkout: ' . $e->getMessage());
        }
    }
}