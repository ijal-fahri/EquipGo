@extends('layouts.app')

@section('title', 'Dashboard Admin - EquipGo')

@section('content')
    <div class="flex min-h-screen bg-zinc-950 font-alatsi">
        @include('layouts.sidebar-1')

        <div class="flex-1 md:ml-64 flex flex-col transition-all duration-300">
            @include('layouts.header')

            <main class="flex-1 p-6 overflow-y-auto">
                <div class="bg-gradient-to-r from-[#56b949] to-[#3a9a2f] rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl mb-8 group"
                    data-aos="fade-up">
                    <div class="relative z-10">
                        <h2 class="text-4xl font-alkatra font-bold mb-2">Panel Admin EquipGo</h2>
                        <p class="font-alatsi text-lg opacity-90 max-w-2xl">
                            Selamat datang, <b>{{ Auth::user()->username ?? 'Admin' }}</b>. Pantau statistik dan kelola
                            sistem dengan mudah.
                        </p>
                    </div>
                    <img src="{{ asset('storage/icon/mountain1.png') }}" alt="Mountain Background"
                        class="absolute -bottom-32 -right-2 w-96 opacity-20 transform rotate-6 transition-transform group-hover:rotate-0 duration-700 pointer-events-none">
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-[#56b949]/50 transition-all duration-300 group hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="100">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Total Alat</p>
                                <h3
                                    class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-[#56b949] transition-colors">
                                    124</h3>
                            </div>
                            <div
                                class="w-12 h-12 bg-[#56b949]/10 rounded-xl flex items-center justify-center text-[#56b949] group-hover:bg-[#56b949] group-hover:text-white transition-all shadow-[0_0_15px_rgba(86,185,73,0.3)]">
                                <i class="fas fa-campground text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-blue-500/50 transition-all duration-300 group hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="200">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Penyewaan Aktif</p>
                                <h3
                                    class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-blue-500 transition-colors">
                                    8</h3>
                            </div>
                            <div
                                class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                                <i class="fas fa-clock text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-purple-500/50 transition-all duration-300 group hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="300">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Total User</p>
                                <h3
                                    class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-purple-500 transition-colors">
                                    45</h3>
                            </div>
                            <div
                                class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center text-purple-500 group-hover:bg-purple-500 group-hover:text-white transition-all shadow-[0_0_15px_rgba(168,85,247,0.3)]">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-lg hover:border-[#ff9f43]/50 transition-all duration-300 group hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Pendapatan</p>
                                <h3
                                    class="text-4xl font-bold font-alkatra text-white mt-2 group-hover:text-[#ff9f43] transition-colors">
                                    Rp 2.5jt</h3>
                            </div>
                            <div
                                class="w-12 h-12 bg-[#ff9f43]/10 rounded-xl flex items-center justify-center text-[#ff9f43] group-hover:bg-[#ff9f43] group-hover:text-white transition-all shadow-[0_0_15px_rgba(255,159,67,0.3)]">
                                <i class="fas fa-wallet text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" data-aos="fade-up" data-aos-delay="500">
                    <div class="lg:col-span-2 bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-lg">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-8 bg-[#56b949] rounded-full"></div>
                                <h3 class="text-2xl font-bold font-alkatra text-white">Log Aktivitas Terbaru</h3>
                            </div>
                            <button
                                class="text-sm font-bold text-[#56b949] hover:text-[#ff9f43] transition-colors flex items-center gap-2">
                                Lihat Semua <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="text-gray-400 border-b border-zinc-800 text-sm font-alatsi uppercase tracking-wider">
                                        <th class="py-4 px-2 font-medium">User</th>
                                        <th class="py-4 px-2 font-medium">Aktivitas</th>
                                        <th class="py-4 px-2 font-medium">Waktu</th>
                                        <th class="py-4 px-2 font-medium text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm font-alatsi">
                                    <!-- Item 1 -->
                                    <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50">
                                        <td class="py-4 px-2 flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-blue-500/20 border border-blue-500/30 flex items-center justify-center text-blue-500 font-bold text-xs">
                                                AD
                                            </div>
                                            <span class="text-white font-medium">Admin</span>
                                        </td>
                                        <td class="py-4 px-2 text-gray-300">Menambahkan alat baru <span
                                                class="text-white font-bold">Tenda Eiger</span></td>
                                        <td class="py-4 px-2 text-gray-500"><i class="far fa-clock mr-1"></i> 2 menit lalu
                                        </td>
                                        <td class="py-4 px-2 text-right">
                                            <span
                                                class="inline-block px-3 py-1 rounded-full bg-[#56b949]/20 text-[#56b949] text-xs font-bold border border-[#56b949]/20">Success</span>
                                        </td>
                                    </tr>
                                    <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50">
                                        <td class="py-4 px-2 flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-purple-500/20 border border-purple-500/30 flex items-center justify-center text-purple-500 font-bold text-xs">
                                                UD
                                            </div>
                                            <span class="text-white font-medium">Udin Petot</span>
                                        </td>
                                        <td class="py-4 px-2 text-gray-300">Login ke sistem</td>
                                        <td class="py-4 px-2 text-gray-500"><i class="far fa-clock mr-1"></i> 15 menit lalu
                                        </td>
                                        <td class="py-4 px-2 text-right">
                                            <span
                                                class="inline-block px-3 py-1 rounded-full bg-blue-500/20 text-blue-500 text-xs font-bold border border-blue-500/20">Login</span>
                                        </td>
                                    </tr>

                                    <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50">
                                        <td class="py-4 px-2 flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-orange-500/20 border border-orange-500/30 flex items-center justify-center text-orange-500 font-bold text-xs">
                                                ST
                                            </div>
                                            <span class="text-white font-medium">Siti Aminah</span>
                                        </td>
                                        <td class="py-4 px-2 text-gray-300">Mengembalikan <span
                                                class="text-white font-bold">Carrier 60L</span></td>
                                        <td class="py-4 px-2 text-gray-500"><i class="far fa-clock mr-1"></i> 1 jam lalu
                                        </td>
                                        <td class="py-4 px-2 text-right">
                                            <span
                                                class="inline-block px-3 py-1 rounded-full bg-[#ff9f43]/20 text-[#ff9f43] text-xs font-bold border border-[#ff9f43]/20">Return</span>
                                        </td>
                                    </tr>
                                    <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50">
                                        <td class="py-4 px-2 flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-red-500/20 border border-red-500/30 flex items-center justify-center text-red-500 font-bold text-xs">
                                                GS
                                            </div>
                                            <span class="text-white font-medium">Guest</span>
                                        </td>
                                        <td class="py-4 px-2 text-gray-300">Gagal Login (Password Salah)</td>
                                        <td class="py-4 px-2 text-gray-500"><i class="far fa-clock mr-1"></i> 2 jam lalu
                                        </td>
                                        <td class="py-4 px-2 text-right">
                                            <span
                                                class="inline-block px-3 py-1 rounded-full bg-red-500/20 text-red-500 text-xs font-bold border border-red-500/20">Failed</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-lg h-fit">
                        <h3 class="text-2xl font-bold font-alkatra text-white mb-6 pl-2 border-l-4 border-[#ff9f43]">Aksi
                            Cepat</h3>
                        <div class="space-y-4">
                            <button
                                class="w-full flex items-center justify-between p-4 rounded-xl bg-zinc-950 border border-zinc-800 hover:border-[#56b949] group transition-all duration-300 hover:shadow-[0_0_15px_rgba(86,185,73,0.1)]">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-[#56b949]/10 flex items-center justify-center text-[#56b949] group-hover:bg-[#56b949] group-hover:text-white transition-all">
                                        <i class="fas fa-plus text-lg"></i>
                                    </div>
                                    <div class="text-left">
                                        <span
                                            class="block font-bold text-white group-hover:text-[#56b949] transition-colors">Tambah
                                            Alat</span>
                                        <span class="text-xs text-gray-500">Input data alat baru</span>
                                    </div>
                                </div>
                                <i
                                    class="fas fa-chevron-right text-gray-600 group-hover:text-[#56b949] transition-transform group-hover:translate-x-1"></i>
                            </button>

                            <button
                                class="w-full flex items-center justify-between p-4 rounded-xl bg-zinc-950 border border-zinc-800 hover:border-[#ff9f43] group transition-all duration-300 hover:shadow-[0_0_15px_rgba(255,159,67,0.1)]">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-[#ff9f43]/10 flex items-center justify-center text-[#ff9f43] group-hover:bg-[#ff9f43] group-hover:text-white transition-all">
                                        <i class="fas fa-file-invoice text-lg"></i>
                                    </div>
                                    <div class="text-left">
                                        <span
                                            class="block font-bold text-white group-hover:text-[#ff9f43] transition-colors">Laporan
                                            Bulanan</span>
                                        <span class="text-xs text-gray-500">Unduh rekap data</span>
                                    </div>
                                </div>
                                <i
                                    class="fas fa-chevron-right text-gray-600 group-hover:text-[#ff9f43] transition-transform group-hover:translate-x-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
@endsection
