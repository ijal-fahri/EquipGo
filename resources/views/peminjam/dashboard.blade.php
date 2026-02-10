@extends('layouts.app')

@section('title', 'Dashboard Peminjam - EquipGo')

@section('content')
<div class="min-h-screen bg-zinc-950 font-alatsi">
    
    <!-- Include Navbar Peminjam -->
    @include('layouts.sidebar-3')

    <!-- Main Content (Padding Top untuk menghindari Navbar Fixed) -->
    <main class="container mx-auto px-6 pt-28 pb-12">
        
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-[#56b949] to-[#3a9a2f] rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-2xl mb-12 group" data-aos="fade-up">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block py-1 px-3 rounded-full bg-white/20 text-xs font-bold mb-4 border border-white/20">Member Area</span>
                <h1 class="text-4xl md:text-5xl font-alkatra font-bold mb-4">Halo, {{ Auth::user()->username }}! 👋</h1>
                <p class="font-alatsi text-lg opacity-90 leading-relaxed">
                    Siap berpetualang lagi? Cek status peminjamanmu atau cari perlengkapan baru untuk perjalanan berikutnya.
                </p>
                <div class="mt-8 flex gap-4">
                    <a href="/" class="bg-white text-[#56b949] px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-gray-100 transition-all flex items-center gap-2">
                        <i class="fas fa-search"></i> Cari Alat
                    </a>
                </div>
            </div>
            <!-- Dekorasi -->
            <i class="fas fa-hiking absolute -bottom-4 -right-8 text-[14rem] text-white/10 transform -rotate-12 transition-transform group-hover:rotate-0 duration-700"></i>
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        </div>

        <!-- Status Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Card 1: Sedang Dipinjam -->
            <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-[#56b949]/50 transition-all group" data-aos="fade-up" data-aos-delay="100">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-[#56b949]/10 rounded-xl flex items-center justify-center text-[#56b949] group-hover:scale-110 transition-transform">
                        <i class="fas fa-box-open text-xl"></i>
                    </div>
                    <span class="bg-[#56b949]/10 text-[#56b949] text-xs px-2 py-1 rounded-lg font-bold">Aktif</span>
                </div>
                <h3 class="text-3xl font-bold font-alkatra text-white mb-1">0</h3>
                <p class="text-gray-400 text-sm">Alat Sedang Dipinjam</p>
            </div>

            <!-- Card 2: Menunggu Persetujuan -->
            <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-[#ff9f43]/50 transition-all group" data-aos="fade-up" data-aos-delay="200">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-[#ff9f43]/10 rounded-xl flex items-center justify-center text-[#ff9f43] group-hover:scale-110 transition-transform">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <span class="bg-[#ff9f43]/10 text-[#ff9f43] text-xs px-2 py-1 rounded-lg font-bold">Pending</span>
                </div>
                <h3 class="text-3xl font-bold font-alkatra text-white mb-1">0</h3>
                <p class="text-gray-400 text-sm">Menunggu Konfirmasi</p>
            </div>

            <!-- Card 3: Total Riwayat -->
            <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-blue-500/50 transition-all group" data-aos="fade-up" data-aos-delay="300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                        <i class="fas fa-history text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold font-alkatra text-white mb-1">0</h3>
                <p class="text-gray-400 text-sm">Total Riwayat Peminjaman</p>
            </div>
        </div>

        <!-- Section Riwayat Terbaru (Placeholder) -->
        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8 shadow-xl" data-aos="fade-up" data-aos-delay="400">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold font-alkatra text-white">Riwayat Peminjaman Terbaru</h2>
                <button class="text-sm font-bold text-[#56b949] hover:text-[#ff9f43] transition-colors flex items-center gap-2">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </button>
            </div>
            
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600">
                    <i class="fas fa-clipboard-list text-3xl"></i>
                </div>
                <p class="text-gray-400 font-medium">Belum ada riwayat peminjaman.</p>
                <p class="text-gray-600 text-sm mt-1">Mulai petualanganmu dengan menyewa alat sekarang!</p>
            </div>
        </div>

    </main>
</div>
@endsection