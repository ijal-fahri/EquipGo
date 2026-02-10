@extends('layouts.app')

@section('title', 'Data Peminjaman - EquipGo')

@section('content')
<div class="flex min-h-screen bg-zinc-950 font-alatsi">
    <!-- Include Sidebar -->
    @include('layouts.sidebar-1')

    <div class="flex-1 md:ml-64 flex flex-col transition-all duration-300">
        <!-- Include Header -->
        @include('layouts.header')

        <main class="flex-1 p-6 overflow-y-auto">
            
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-8" data-aos="fade-down">
                <div>
                    <h1 class="text-3xl font-bold font-alkatra text-white">Data Peminjaman</h1>
                    <p class="text-gray-400 mt-1">Pantau riwayat dan status peminjaman alat.</p>
                </div>
                <!-- Tombol Export (Opsional/Placeholder) -->
                <button class="bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2 group">
                    <i class="fas fa-file-export group-hover:text-[#56b949] transition-colors"></i> Export Laporan
                </button>
            </div>

            <!-- Tabel Card -->
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-delay="100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 border-b border-zinc-800 text-sm font-alatsi uppercase tracking-wider">
                                <th class="py-4 px-4 font-medium">ID</th>
                                <th class="py-4 px-4 font-medium">Peminjam</th>
                                <th class="py-4 px-4 font-medium">Tanggal Pinjam</th>
                                <th class="py-4 px-4 font-medium">Rencana Kembali</th>
                                <th class="py-4 px-4 font-medium text-center">Status</th>
                                <th class="py-4 px-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-alatsi">
                            @forelse ($peminjamans as $pinjam)
                            <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50 last:border-0">
                                <td class="py-4 px-4 text-gray-500">#{{ $pinjam->id }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-zinc-800 flex items-center justify-center text-xs font-bold text-[#ff9f43] border border-zinc-700">
                                            {{ substr($pinjam->user->nama ?? 'U', 0, 1) }}
                                        </div>
                                        <span class="text-white font-bold">{{ $pinjam->user->nama ?? 'User Terhapus' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-gray-300">
                                    <i class="far fa-calendar-alt mr-1 text-gray-500"></i>
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 text-gray-300">
                                    <i class="far fa-calendar-check mr-1 text-gray-500"></i>
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @php
                                        $statusClass = '';
                                        $statusLabel = ucfirst($pinjam->status);
                                        
                                        switch($pinjam->status) {
                                            case 'dipinjam':
                                                $statusClass = 'bg-blue-500/10 text-blue-500 border-blue-500/20';
                                                break;
                                            case 'kembali':
                                                $statusClass = 'bg-[#56b949]/10 text-[#56b949] border-[#56b949]/20';
                                                break;
                                            case 'telat':
                                                $statusClass = 'bg-red-500/10 text-red-500 border-red-500/20';
                                                break;
                                            case 'menunggu':
                                                $statusClass = 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-500/10 text-gray-500 border-gray-500/20';
                                        }
                                    @endphp
                                    <span class="{{ $statusClass }} border text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <button class="w-8 h-8 rounded-lg bg-zinc-800 text-gray-400 hover:bg-[#ff9f43] hover:text-white transition-all flex items-center justify-center" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-box-open text-4xl mb-3 opacity-50"></i>
                                        <p>Belum ada data peminjaman.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection