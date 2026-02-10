@extends('layouts.app')

@section('title', 'Data Pengembalian - EquipGo')

@section('content')
<div class="flex min-h-screen bg-zinc-950 font-alatsi">
    <!-- Include Sidebar -->
    @include('layouts.sidebar-2')

    <div class="flex-1 md:ml-64 flex flex-col transition-all duration-300">
        <!-- Include Header -->
        @include('layouts.header')

        <main class="flex-1 p-6 overflow-y-auto">
            
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-8" data-aos="fade-down">
                <div>
                    <h1 class="text-3xl font-bold font-alkatra text-white">Data Pengembalian</h1>
                    <p class="text-gray-400 mt-1">Riwayat pengembalian alat, kondisi barang, dan denda.</p>
                </div>
                <!-- Tombol Cetak Laporan -->
                <button class="bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2 group shadow-lg">
                    <i class="fas fa-print group-hover:text-[#56b949] transition-colors"></i> Cetak Laporan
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
                                <th class="py-4 px-4 font-medium">Tgl Kembali (Aktual)</th>
                                <th class="py-4 px-4 font-medium text-center">Kondisi Alat</th>
                                <th class="py-4 px-4 font-medium">Denda</th>
                                <th class="py-4 px-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-alatsi">
                            @forelse ($pengembalians ?? [] as $kembali)
                            <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50 last:border-0">
                                <td class="py-4 px-4 text-gray-500">#{{ $kembali->id }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-zinc-800 flex items-center justify-center text-xs font-bold text-[#ff9f43] border border-zinc-700">
                                            {{ substr($kembali->peminjaman->user->nama ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="text-white font-bold block">{{ $kembali->peminjaman->user->nama ?? 'User Hilang' }}</span>
                                            <span class="text-xs text-gray-500">Ref: #{{ $kembali->peminjaman_id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-gray-300">
                                    <i class="far fa-calendar-check mr-1 text-[#56b949]"></i>
                                    {{ \Carbon\Carbon::parse($kembali->tanggal_kembali_aktual)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @php
                                        $kondisiClass = '';
                                        $kondisiIcon = '';
                                        $kondisiText = ucfirst($kembali->kondisi_alat);

                                        switch(strtolower($kembali->kondisi_alat)) {
                                            case 'baik':
                                                $kondisiClass = 'bg-[#56b949]/10 text-[#56b949] border-[#56b949]/20';
                                                $kondisiIcon = 'fa-check-circle';
                                                break;
                                            case 'rusak':
                                                $kondisiClass = 'bg-red-500/10 text-red-500 border-red-500/20';
                                                $kondisiIcon = 'fa-exclamation-triangle';
                                                break;
                                            case 'hilang':
                                                $kondisiClass = 'bg-orange-500/10 text-orange-500 border-orange-500/20';
                                                $kondisiIcon = 'fa-search';
                                                break;
                                            default:
                                                $kondisiClass = 'bg-gray-500/10 text-gray-500 border-gray-500/20';
                                                $kondisiIcon = 'fa-info-circle';
                                        }
                                    @endphp
                                    <span class="{{ $kondisiClass }} border text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider inline-flex items-center gap-1">
                                        <i class="fas {{ $kondisiIcon }}"></i> {{ $kondisiText }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-bold">
                                    @if($kembali->denda > 0)
                                        <span class="text-red-500">Rp {{ number_format($kembali->denda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-[#56b949]">Rp 0 (Aman)</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <button class="w-8 h-8 rounded-lg bg-zinc-800 text-gray-400 hover:bg-[#ff9f43] hover:text-white transition-all flex items-center justify-center" title="Lihat Detail Transaksi">
                                        <i class="fas fa-file-invoice"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center" data-aos="zoom-in">
                                        <div class="w-16 h-16 bg-zinc-800 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-clipboard-check text-2xl opacity-50"></i>
                                        </div>
                                        <p class="font-medium text-lg">Belum ada data pengembalian.</p>
                                        <p class="text-sm opacity-60">Data akan muncul setelah user mengembalikan alat.</p>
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