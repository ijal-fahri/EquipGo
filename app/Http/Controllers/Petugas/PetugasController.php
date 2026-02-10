<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\User;
use App\Models\Peminjaman;

class PetugasController extends Controller
{
    public function index()
    {
        $totalAlat = Alat::count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        $totalUser = User::where('role', 3)->count();
        $pendapatan = 0; 

        return view('petugas.dashboard', compact('totalAlat', 'peminjamanAktif', 'totalUser', 'pendapatan'));
    }
}