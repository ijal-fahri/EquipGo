@extends('layouts.app')

@section('title', 'Keranjang Saya - EquipGo')

@section('content')
    <div class="min-h-screen bg-zinc-950 font-alatsi">
        @include('layouts.sidebar-3')

        <main class="container mx-auto px-6 pt-28 pb-12">
            <div class="flex items-center gap-3 mb-8" data-aos="fade-right">
                <h1 class="text-3xl font-bold font-alkatra text-white">Keranjang Peminjaman</h1>
                <span
                    class="bg-[#56b949]/20 text-[#56b949] px-3 py-1 rounded-full text-xs font-bold border border-[#56b949]/30">
                    {{ count(session('cart', [])) }} Item
                </span>
            </div>

            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-[#56b949]/20 border border-[#56b949] text-[#56b949] rounded-xl flex items-center gap-3">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-500/20 border border-red-500 text-red-500 rounded-xl flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @if (session('cart'))
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Daftar Item -->
                    <div class="lg:col-span-2 space-y-4" data-aos="fade-up">
                        @foreach (session('cart') as $id => $details)
                            <div
                                class="bg-zinc-900 border border-zinc-800 rounded-2xl p-4 flex flex-col sm:flex-row items-center gap-6 shadow-lg relative group overflow-hidden">
                                <!-- Gambar -->
                                <div class="w-full sm:w-24 h-24 rounded-xl bg-zinc-800 overflow-hidden flex-shrink-0">
                                    @if ($details['foto_alat'])
                                        <img src="{{ asset('storage/' . $details['foto_alat']) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-zinc-600"><i
                                                class="fas fa-image text-2xl"></i></div>
                                    @endif
                                </div>

                                <!-- Info -->
                                <div class="flex-grow text-center sm:text-left">
                                    <h3 class="text-white font-bold text-xl mb-1">{{ $details['nama_alat'] }}</h3>
                                    <p class="text-[#56b949] font-medium mb-1">Rp
                                        {{ number_format($details['harga_sewa'], 0, ',', '.') }} <span
                                            class="text-gray-500 text-xs font-normal">/ hari</span></p>
                                    <p class="text-gray-500 text-xs">Jumlah: <strong
                                            class="text-white">{{ $details['jumlah'] }}</strong> unit</p>
                                </div>

                                <!-- Hapus Button -->
                                <form action="{{ route('keranjang.hapus') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button type="submit"
                                        class="w-10 h-10 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all"
                                        title="Hapus dari keranjang">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary Card -->
                    <div class="lg:col-span-1" data-aos="fade-left">
                        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl sticky top-28">
                            <h3 class="text-xl font-bold font-alkatra text-white mb-6 border-b border-zinc-800 pb-4">
                                Ringkasan Pesanan</h3>

                            @php
                                $total = 0;
                                foreach (session('cart') as $id => $details) {
                                    $total += $details['harga_sewa'] * $details['jumlah'];
                                }
                            @endphp

                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between items-center text-sm text-gray-400">
                                    <span>Total Item</span>
                                    <span class="text-white">{{ count(session('cart')) }} barang</span>
                                </div>
                                <div class="flex justify-between items-center text-sm text-gray-400">
                                    <span>Durasi Default</span>
                                    <span class="text-white">1 Hari</span>
                                </div>
                                <div class="border-t border-zinc-800 my-2"></div>
                                <div class="flex justify-between items-center">
                                    <span class="text-white font-bold">Total Estimasi</span>
                                    <span class="text-[#56b949] font-bold text-xl">Rp
                                        {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <form action="{{ route('keranjang.checkout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full py-3.5 bg-[#56b949] hover:bg-[#46a33b] text-white rounded-xl font-bold transition-all shadow-lg shadow-[#56b949]/20 flex items-center justify-center gap-2 group">
                                    Ajukan Peminjaman
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </form>

                            <a href="{{ route('pinjamalat.index') }}"
                                class="block text-center mt-4 text-gray-500 hover:text-white text-sm transition-colors">
                                <i class="fas fa-plus mr-1"></i> Tambah barang lain
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-20 bg-zinc-900/50 rounded-3xl border border-zinc-800 border-dashed"
                    data-aos="zoom-in">
                    <div
                        class="w-24 h-24 bg-zinc-800 rounded-full flex items-center justify-center mb-6 text-zinc-600 animate-pulse">
                        <i class="fas fa-shopping-basket text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-2 font-alkatra">Keranjang Masih Kosong</h2>
                    <p class="text-gray-500 mb-8 max-w-md text-center">Sepertinya Anda belum memilih perlengkapan apapun
                        untuk petualangan Anda.</p>
                    <a href="{{ route('pinjamalat.index') }}"
                        class="px-8 py-3 bg-[#ff9f43] hover:bg-[#e68a30] text-black font-bold rounded-xl transition-all shadow-lg shadow-[#ff9f43]/20 flex items-center gap-2">
                        <i class="fas fa-search"></i> Mulai Belanja
                    </a>
                </div>
            @endif
        </main>
    </div>
@endsection
