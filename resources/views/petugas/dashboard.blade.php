@extends('layouts.app')

@section('title', 'Dashboard Petugas - EquipGo')

@section('content')
<div class="flex min-h-screen bg-zinc-950 font-alatsi">
    
    <!-- Include Sidebar Petugas -->
    @include('layouts.sidebar-2')

    <div class="flex-1 md:ml-64 flex flex-col transition-all duration-300">
        
        <!-- Include Header Universal -->
        @include('layouts.header')

        <main class="flex-1 p-6 overflow-y-auto">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-[#56b949] to-[#3a9a2f] rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl mb-8 group" data-aos="fade-up">
                <div class="relative z-10">
                    <h2 class="text-4xl font-alkatra font-bold mb-2">Area Kerja Petugas</h2>
                    <p class="font-alatsi text-lg opacity-90 max-w-2xl">
                        Selamat bertugas, <b>{{ Auth::user()->nama ?? 'Petugas' }}</b>. Kelola peminjaman dan pengembalian alat dengan teliti.
                    </p>
                </div>
                <i class="fas fa-clipboard-check absolute -bottom-4 -right-4 text-[12rem] text-white/10 transform -rotate-12 transition-transform group-hover:rotate-0 duration-700"></i>
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            </div>

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-[#56b949]/50 transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Total Alat</p>
                            <h3 class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-[#56b949] transition-colors">{{ $totalAlat ?? 0 }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-[#56b949]/10 rounded-xl flex items-center justify-center text-[#56b949] group-hover:bg-[#56b949] group-hover:text-white transition-all shadow-[0_0_15px_rgba(86,185,73,0.3)]">
                            <i class="fas fa-campground text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-blue-500/50 transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Sedang Dipinjam</p>
                            <h3 class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-blue-500 transition-colors">{{ $peminjamanAktif ?? 0 }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-purple-500/50 transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Total Peminjam</p>
                            <h3 class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-purple-500 transition-colors">{{ $totalUser ?? 0 }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center text-purple-500 group-hover:bg-purple-500 group-hover:text-white transition-all shadow-[0_0_15px_rgba(168,85,247,0.3)]">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-[#ff9f43]/50 transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="400">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Perlu Diproses</p>
                            <h3 class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-[#ff9f43] transition-colors">3</h3>
                        </div>
                        <div class="w-12 h-12 bg-[#ff9f43]/10 rounded-xl flex items-center justify-center text-[#ff9f43] group-hover:bg-[#ff9f43] group-hover:text-white transition-all shadow-[0_0_15px_rgba(255,159,67,0.3)]">
                            <i class="fas fa-exclamation-circle text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" data-aos="fade-up" data-aos-delay="500">
                 <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-lg">
                    <h3 class="text-2xl font-bold font-alkatra text-white mb-6 pl-2 border-l-4 border-[#56b949]">Menu Cepat</h3>
                    <div class="space-y-4">
                        <a href="{{ route('peminjaman.index') }}" class="w-full flex items-center justify-between p-4 rounded-xl bg-zinc-950 border border-zinc-800 hover:border-[#56b949] group transition-all duration-300 hover:shadow-[0_0_15px_rgba(86,185,73,0.1)]">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-[#56b949]/10 flex items-center justify-center text-[#56b949] group-hover:bg-[#56b949] group-hover:text-white transition-all">
                                    <i class="fas fa-plus text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <span class="block font-bold text-white group-hover:text-[#56b949] transition-colors">Input Peminjaman</span>
                                    <span class="text-xs text-gray-500">Catat transaksi baru</span>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-600 group-hover:text-[#56b949] transition-transform group-hover:translate-x-1"></i>
                        </a>

                         <a href="{{ route('pengembalian.index') }}" class="w-full flex items-center justify-between p-4 rounded-xl bg-zinc-950 border border-zinc-800 hover:border-[#ff9f43] group transition-all duration-300 hover:shadow-[0_0_15px_rgba(255,159,67,0.1)]">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-[#ff9f43]/10 flex items-center justify-center text-[#ff9f43] group-hover:bg-[#ff9f43] group-hover:text-white transition-all">
                                    <i class="fas fa-undo text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <span class="block font-bold text-white group-hover:text-[#ff9f43] transition-colors">Proses Pengembalian</span>
                                    <span class="text-xs text-gray-500">Cek kondisi alat kembali</span>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-600 group-hover:text-[#ff9f43] transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                 </div>
            </div>

        </main>
    </div>
</div>

<!-- Mobile Sidebar Script -->
<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('-translate-x-full');
    });
</script>
@endsection