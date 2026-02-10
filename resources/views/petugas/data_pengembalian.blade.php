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
            
            {{-- Notifikasi --}}
            @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-xl mb-6 flex items-center gap-3 animate-fade-in-down">
                <i class="fas fa-check-circle text-xl"></i>
                <div><span class="font-bold">Berhasil!</span> {{ session('success') }}</div>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-xl mb-6 flex items-center gap-3 animate-fade-in-down">
                <i class="fas fa-exclamation-circle text-xl"></i>
                <div><span class="font-bold">Gagal!</span> {{ session('error') }}</div>
            </div>
            @endif
            
            <!-- SECTION 1: PEMINJAMAN AKTIF (MONITORING) -->
            <div class="mb-10">
                <div class="flex justify-between items-end mb-6" data-aos="fade-down">
                    <div>
                        <h1 class="text-3xl font-bold font-alkatra text-white">Monitoring Peminjaman</h1>
                        <p class="text-gray-400 mt-1">Daftar alat yang sedang dipinjam dan perlu dikembalikan.</p>
                    </div>
                </div>

                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl relative overflow-hidden" data-aos="fade-up">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-gray-400 border-b border-zinc-800 text-sm font-alatsi uppercase tracking-wider">
                                    <th class="py-4 px-4 font-medium">Info Peminjam</th>
                                    <th class="py-4 px-4 font-medium">Barang Dipinjam</th>
                                    <th class="py-4 px-4 font-medium">Tenggat Waktu</th>
                                    <th class="py-4 px-4 font-medium text-center">Status Waktu</th>
                                    <th class="py-4 px-4 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-alatsi">
                                @forelse ($sedang_dipinjam as $item)
                                <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50 last:border-0">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center text-sm font-bold text-blue-500 border border-zinc-700">
                                                {{ substr($item->user->nama ?? 'U', 0, 1) }}
                                            </div>
                                            <div>
                                                <span class="text-white font-bold block">{{ $item->user->nama ?? 'User Hilang' }}</span>
                                                <span class="text-xs text-gray-500">ID: #{{ $item->id }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex flex-col gap-1">
                                            @foreach($item->details as $detail)
                                                <span class="text-gray-300 text-xs flex items-center gap-2">
                                                    <i class="fas fa-caret-right text-gray-600"></i>
                                                    {{ $detail->alat->nama_alat ?? 'Alat dihapus' }} 
                                                    <span class="text-[#ff9f43] font-bold">x{{ $detail->jumlah }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-300">
                                        <div class="flex flex-col">
                                            <span class="text-xs text-gray-500">Wajib Kembali:</span>
                                            <span class="font-bold">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @php
                                            $tenggat = \Carbon\Carbon::parse($item->tanggal_kembali);
                                            $sekarang = now();
                                            $terlambat = $sekarang->gt($tenggat);
                                            $selisihHari = $sekarang->diffInDays($tenggat);
                                        @endphp

                                        @if($terlambat)
                                            <span class="bg-red-500/10 text-red-500 border border-red-500/20 px-3 py-1 rounded-full text-xs font-bold animate-pulse">
                                                Telat {{ $selisihHari }} Hari
                                            </span>
                                        @else
                                            <span class="bg-blue-500/10 text-blue-500 border border-blue-500/20 px-3 py-1 rounded-full text-xs font-bold">
                                                Sisa {{ $selisihHari }} Hari
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <button onclick="openReturnModal('modal-return-{{ $item->id }}')" class="bg-[#56b949] hover:bg-[#46a33b] text-white px-4 py-2 rounded-xl font-bold transition-all shadow-lg shadow-[#56b949]/20 text-xs flex items-center gap-2 ml-auto">
                                            <i class="fas fa-undo-alt"></i> Proses Kembali
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500 italic">
                                        Tidak ada alat yang sedang dipinjam saat ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: RIWAYAT PENGEMBALIAN -->
            <div class="mt-12">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold font-alkatra text-white border-l-4 border-[#ff9f43] pl-3">Riwayat Pengembalian</h2>
                    <button class="text-sm text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>

                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-gray-400 border-b border-zinc-800 text-sm font-alatsi uppercase tracking-wider">
                                    <th class="py-4 px-4 font-medium">ID Transaksi</th>
                                    <th class="py-4 px-4 font-medium">Peminjam</th>
                                    <th class="py-4 px-4 font-medium">Tgl Kembali (Aktual)</th>
                                    <th class="py-4 px-4 font-medium text-center">Kondisi</th>
                                    <th class="py-4 px-4 font-medium">Denda</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-alatsi">
                                @forelse ($riwayat_pengembalian as $kembali)
                                <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50 last:border-0">
                                    <td class="py-4 px-4 text-gray-500">#{{ $kembali->id }}</td>
                                    <td class="py-4 px-4">
                                        <span class="text-white font-bold block">{{ $kembali->peminjaman->user->nama ?? '-' }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-gray-300">
                                        {{ \Carbon\Carbon::parse($kembali->tanggal_kembali_aktual)->format('d M Y H:i') }}
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @php
                                            $color = match($kembali->kondisi_alat) {
                                                'baik' => 'text-[#56b949] bg-[#56b949]/10 border-[#56b949]/20',
                                                'rusak' => 'text-red-500 bg-red-500/10 border-red-500/20',
                                                'hilang' => 'text-orange-500 bg-orange-500/10 border-orange-500/20',
                                                default => 'text-gray-500',
                                            };
                                        @endphp
                                        <span class="{{ $color }} border px-3 py-1 rounded-full text-xs font-bold uppercase">
                                            {{ $kembali->kondisi_alat }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 font-bold text-gray-300">
                                        Rp {{ number_format($kembali->denda, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500">Belum ada riwayat pengembalian.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

{{-- MODAL PROSES PENGEMBALIAN --}}
@foreach($sedang_dipinjam as $item)
<div id="modal-return-{{ $item->id }}" class="fixed inset-0 z-[9999] hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity opacity-0 modal-backdrop" onclick="closeReturnModal('modal-return-{{ $item->id }}')"></div>
    
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-[#18181b] border border-zinc-800 text-left shadow-2xl transition-all scale-95 opacity-0 modal-content">
                
                <form action="{{ route('pengembalian.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="peminjaman_id" value="{{ $item->id }}">
                    
                    <div class="bg-zinc-900 px-6 py-4 border-b border-zinc-800 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white font-alkatra">Proses Pengembalian</h3>
                        <button type="button" onclick="closeReturnModal('modal-return-{{ $item->id }}')" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        {{-- Info Ringkas --}}
                        <div class="bg-zinc-800/50 p-4 rounded-xl border border-zinc-700/50 text-sm">
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-400">Peminjam</span>
                                <span class="text-white font-bold">{{ $item->user->nama ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Jadwal Kembali</span>
                                <span class="text-blue-400 font-medium">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</span>
                            </div>
                        </div>

                        {{-- Input Kondisi --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Kondisi Alat</label>
                            <select name="kondisi_alat" class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-[#56b949] transition-colors" required>
                                <option value="baik">Baik (Lengkap & Normal)</option>
                                <option value="rusak">Rusak / Cacat</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>

                        {{-- Input Denda --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Denda (Rp)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">Rp</span>
                                <input type="number" name="denda" class="w-full bg-zinc-900 border border-zinc-700 rounded-xl pl-12 pr-4 py-2.5 text-white focus:outline-none focus:border-[#56b949] transition-colors" placeholder="0" min="0">
                            </div>
                            <p class="text-xs text-gray-500 mt-1 italic">*Isi jika ada keterlambatan atau kerusakan.</p>
                        </div>
                    </div>

                    <div class="bg-zinc-900 px-6 py-4 border-t border-zinc-800 flex justify-end gap-3">
                        <button type="button" onclick="closeReturnModal('modal-return-{{ $item->id }}')" class="px-4 py-2 rounded-xl bg-zinc-800 text-gray-300 hover:bg-zinc-700 font-bold text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#56b949] hover:bg-[#46a33b] text-white font-bold text-sm shadow-lg shadow-[#56b949]/20">
                            <i class="fas fa-check-circle mr-1"></i> Selesai
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    function openReturnModal(id) {
        const modal = document.getElementById(id);
        if(!modal) return;
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            modal.querySelector('.modal-backdrop').classList.remove('opacity-0');
            modal.querySelector('.modal-content').classList.remove('scale-95', 'opacity-0');
            modal.querySelector('.modal-content').classList.add('scale-100', 'opacity-100');
        });
    }

    function closeReturnModal(id) {
        const modal = document.getElementById(id);
        if(!modal) return;
        modal.querySelector('.modal-backdrop').classList.add('opacity-0');
        modal.querySelector('.modal-content').classList.remove('scale-100', 'opacity-100');
        modal.querySelector('.modal-content').classList.add('scale-95', 'opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }
</script>
@endsection