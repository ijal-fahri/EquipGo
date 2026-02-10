@extends('layouts.app')

@section('title', 'Data Peminjaman - EquipGo Petugas')

@section('content')
<div class="flex min-h-screen bg-zinc-950 font-alatsi">
    <!-- Include Sidebar Petugas -->
    @include('layouts.sidebar-2')

    <div class="flex-1 md:ml-64 flex flex-col transition-all duration-300">
        <!-- Include Header -->
        @include('layouts.header')

        <main class="flex-1 p-6 overflow-y-auto">
            
            {{-- Alert Section --}}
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

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-8" data-aos="fade-down">
                <div>
                    <h1 class="text-3xl font-bold font-alkatra text-white">Kelola Peminjaman</h1>
                    <p class="text-gray-400 mt-1">Daftar transaksi peminjaman alat.</p>
                </div>
            </div>

            <!-- Tabel Transaksi -->
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl" data-aos="fade-up">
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
                                        <div>
                                            <span class="text-white font-bold block">{{ $pinjam->user->nama ?? 'User Hilang' }}</span>
                                            <span class="text-xs text-gray-500">{{ $pinjam->user->username ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-gray-300">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 text-gray-300">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @php
                                        $statusClass = match(strtolower($pinjam->status)) {
                                            'dipinjam' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                            'kembali' => 'bg-[#56b949]/10 text-[#56b949] border-[#56b949]/20',
                                            'ditolak', 'telat' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                            'menunggu' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                            default => 'bg-gray-500/10 text-gray-500 border-gray-500/20',
                                        };
                                    @endphp
                                    <span class="{{ $statusClass }} border text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider inline-block min-w-[80px]">
                                        {{ ucfirst($pinjam->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if(strtolower($pinjam->status) == 'menunggu')
                                            <!-- Tombol Terima -->
                                            <form action="{{ route('peminjaman.update', $pinjam->id) }}" method="POST" onsubmit="return confirm('Stok akan dikurangi. Lanjutkan?');">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="dipinjam">
                                                <button type="submit" class="h-8 px-3 rounded-lg bg-[#56b949]/10 text-[#56b949] hover:bg-[#56b949] hover:text-white border border-[#56b949]/20 transition-all flex items-center text-xs font-bold">
                                                    <i class="fas fa-check mr-1"></i> Terima
                                                </button>
                                            </form>
                                            <!-- Tombol Tolak -->
                                            <form action="{{ route('peminjaman.update', $pinjam->id) }}" method="POST" onsubmit="return confirm('Tolak?');">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" class="h-8 w-8 rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white border border-red-500/20 flex items-center justify-center">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <!-- TOMBOL MATA (DETAIL) -->
                                        <button onclick="openModal('modal-{{ $pinjam->id }}')" class="w-8 h-8 rounded-lg bg-zinc-800 text-gray-400 hover:bg-[#ff9f43] hover:text-white border border-zinc-700 hover:border-[#ff9f43] transition-all flex items-center justify-center">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-10 text-gray-500">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- SECTION MODALS (Diletakkan di luar tabel agar layout tidak rusak) --}}
@foreach ($peminjamans as $pinjam)
<div id="modal-{{ $pinjam->id }}" class="fixed inset-0 z-[9999] hidden" role="dialog" aria-modal="true">
    <!-- Backdrop Blur -->
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity opacity-0 modal-backdrop" onclick="closeModal('modal-{{ $pinjam->id }}')"></div>
    
    <!-- Modal Panel -->
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-[#18181b] border border-zinc-800 text-left shadow-2xl transition-all scale-95 opacity-0 modal-content">
                
                <!-- Modal Header -->
                <div class="bg-zinc-900/50 px-6 py-4 border-b border-zinc-800 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-white font-alkatra">
                            Detail Peminjaman <span class="text-[#ff9f43]">#{{ $pinjam->id }}</span>
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Peminjam: <span class="text-white font-medium">{{ $pinjam->user->nama ?? 'User Hilang' }}</span>
                        </p>
                    </div>
                    <button onclick="closeModal('modal-{{ $pinjam->id }}')" class="text-gray-400 hover:text-white transition-colors bg-zinc-800 hover:bg-red-500/20 hover:text-red-500 rounded-lg p-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Modal Body: Informasi Summary -->
                <div class="px-6 py-4 grid grid-cols-2 gap-4 bg-zinc-900/30 border-b border-zinc-800">
                    <div>
                        <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Tanggal Pinjam</span>
                        <p class="text-sm text-gray-300 font-alatsi mt-1">
                            <i class="far fa-calendar-alt mr-1 text-[#56b949]"></i> 
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->isoFormat('D MMMM Y') }}
                        </p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Rencana Kembali</span>
                        <p class="text-sm text-gray-300 font-alatsi mt-1">
                            <i class="far fa-calendar-check mr-1 text-blue-500"></i>
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->isoFormat('D MMMM Y') }}
                        </p>
                    </div>
                </div>

                <!-- Modal Body: Tabel Barang -->
                <div class="px-6 py-4">
                    <h4 class="text-sm text-gray-400 font-bold mb-3 uppercase tracking-wider">Daftar Barang</h4>
                    <div class="overflow-hidden rounded-xl border border-zinc-800">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-zinc-900 text-gray-500 font-alatsi text-xs uppercase">
                                <tr>
                                    <th class="py-3 px-4">Nama Alat</th>
                                    <th class="py-3 px-4 text-center">Jumlah</th>
                                    <th class="py-3 px-4 text-right">Status Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                                @forelse($pinjam->details as $detail)
                                <tr class="text-gray-300 hover:bg-zinc-800/30 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            @if($detail->alat && $detail->alat->foto_alat)
                                                <img src="{{ asset('storage/' . $detail->alat->foto_alat) }}" class="w-10 h-10 rounded-lg object-cover bg-zinc-800 border border-zinc-700">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-zinc-800 flex items-center justify-center text-gray-500 border border-zinc-700">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <span class="font-bold block text-white">{{ $detail->alat->nama_alat ?? 'Alat Terhapus' }}</span>
                                                <span class="text-xs text-gray-500">{{ $detail->alat->kategori->nama_kategori ?? '' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="bg-[#ff9f43]/10 text-[#ff9f43] border border-[#ff9f43]/20 px-2.5 py-1 rounded-md font-bold text-xs">
                                            x{{ $detail->jumlah }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right text-xs">
                                        @if(($detail->alat->stok_tersedia ?? 0) >= $detail->jumlah)
                                            <span class="text-[#56b949] font-bold">
                                                Tersedia ({{ $detail->alat->stok_tersedia }})
                                            </span>
                                        @else
                                            <span class="text-red-500 font-bold">
                                                Stok Kurang ({{ $detail->alat->stok_tersedia ?? 0 }})
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-gray-500">Tidak ada detail barang.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-zinc-900/50 px-6 py-4 border-t border-zinc-800 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-{{ $pinjam->id }}')" class="px-4 py-2 rounded-xl bg-zinc-800 hover:bg-zinc-700 text-white font-bold transition-all border border-zinc-700 text-sm">
                        Tutup
                    </button>
                    
                    @if(strtolower($pinjam->status) == 'menunggu')
                    <form action="{{ route('peminjaman.update', $pinjam->id) }}" method="POST" onsubmit="return confirm('Proses peminjaman?');">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="dipinjam">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#56b949] hover:bg-[#46a33b] text-white font-bold transition-all shadow-lg shadow-[#56b949]/20 text-sm">
                            <i class="fas fa-check mr-1"></i> Terima Sekarang
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if(!modal) return;
        
        modal.classList.remove('hidden');
        const backdrop = modal.querySelector('.modal-backdrop');
        const content = modal.querySelector('.modal-content');

        // Animasi Masuk
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if(!modal) return;

        const backdrop = modal.querySelector('.modal-backdrop');
        const content = modal.querySelector('.modal-content');

        // Animasi Keluar
        backdrop.classList.add('opacity-0');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
</script>
@endsection