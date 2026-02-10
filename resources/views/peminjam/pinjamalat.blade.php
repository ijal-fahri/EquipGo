@extends('layouts.app')

@section('title', 'Katalog Pinjam - EquipGo')

@section('content')
    <div class="min-h-screen bg-zinc-950 font-alatsi">

        @include('layouts.sidebar-3')

        <main class="container mx-auto px-6 pt-28 pb-12">

            <!-- Notifikasi Flash -->
            @if (session('success'))
                <div
                    class="mb-8 p-4 bg-[#56b949]/20 border border-[#56b949] text-[#56b949] rounded-xl flex items-center gap-3 animate-fade-in-down">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-[#56b949] font-bold tracking-wider uppercase text-sm mb-2 block">Katalog Lengkap</span>
                <h1 class="text-4xl md:text-5xl font-alkatra font-bold text-white mb-6">
                    Pilih <span class="text-[#56b949]">Perlengkapan</span> Petualanganmu
                </h1>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                    Temukan peralatan outdoor berkualitas dengan harga bersahabat.
                </p>
            </div>

            <!-- Kategori Filter -->
            <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('pinjamalat.index') }}"
                    class="px-6 py-2.5 rounded-full font-bold border transition-all hover:shadow-[0_0_15px_rgba(86,185,73,0.4)]
                    {{ $activeKategori == 'Semua' ? 'bg-[#56b949] text-black border-[#56b949]' : 'bg-zinc-900 text-gray-400 border-zinc-800 hover:border-[#56b949] hover:text-[#56b949]' }}">
                    Semua
                </a>
                @foreach ($kategoris ?? [] as $kategori)
                    <a href="{{ route('pinjamalat.index', ['kategori' => $kategori->nama_kategori]) }}"
                        class="px-6 py-2.5 rounded-full font-bold border transition-all hover:shadow-[0_0_15px_rgba(86,185,73,0.4)]
                        {{ $activeKategori == $kategori->nama_kategori ? 'bg-[#56b949] text-black border-[#56b949]' : 'bg-zinc-900 text-gray-400 border-zinc-800 hover:border-[#56b949] hover:text-[#56b949]' }}">
                        {{ $kategori->nama_kategori }}
                    </a>
                @endforeach
            </div>

            <!-- Grid Alat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($alats ?? [] as $alat)
                    <div class="group bg-zinc-900 rounded-3xl border border-zinc-800 hover:border-[#56b949]/50 transition-all duration-500 hover:-translate-y-2 flex flex-col h-full overflow-hidden relative shadow-lg"
                        data-aos="fade-up" data-aos-delay="200">

                        <div class="relative h-64 overflow-hidden bg-zinc-950">
                            @if ($alat->foto_alat)
                                <img src="{{ asset('storage/' . $alat->foto_alat) }}" alt="{{ $alat->nama_alat }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div
                                    class="w-full h-full flex flex-col items-center justify-center text-zinc-700 bg-zinc-950">
                                    <i class="fas fa-mountain text-5xl mb-2 opacity-20"></i>
                                    <span class="text-xs uppercase tracking-widest opacity-40">No Image</span>
                                </div>
                            @endif
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-zinc-900 via-transparent to-transparent opacity-80">
                            </div>

                            <!-- Stok Badge -->
                            <div class="absolute top-4 right-4">
                                @if ($alat->stok_tersedia > 0)
                                    <div
                                        class="flex items-center gap-1.5 bg-[#56b949] text-black text-[10px] px-2.5 py-1 rounded-full font-bold uppercase shadow-lg shadow-[#56b949]/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-black animate-pulse"></span>
                                        Ready: {{ $alat->stok_tersedia }}
                                    </div>
                                @else
                                    <div
                                        class="bg-red-500 text-white text-[10px] px-2.5 py-1 rounded-full font-bold uppercase shadow-lg shadow-red-500/20">
                                        Habis
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow relative">
                            <h3 class="text-xl font-bold font-alkatra text-white mb-2 line-clamp-1">{{ $alat->nama_alat }}
                            </h3>
                            <p class="text-gray-500 text-sm mb-6 line-clamp-2 flex-grow">
                                {{ $alat->deskripsi ?? 'Alat berkualitas tinggi.' }}</p>

                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-zinc-800/50">
                                <div>
                                    <p class="text-xs text-gray-400 mb-0.5">Harga Sewa</p>
                                    <p class="text-[#56b949] font-bold text-lg font-alkatra">Rp
                                        {{ number_format($alat->harga_sewa, 0, ',', '.') }}</p>
                                </div>

                                <!-- Tombol Add to Cart -->
                                <button onclick="tambahKeKeranjang({{ $alat->id }}, '{{ $alat->nama_alat }}')"
                                    class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 {{ $alat->stok_tersedia > 0 ? 'bg-white text-black hover:bg-[#ff9f43] hover:text-white hover:scale-110 shadow-lg' : 'bg-zinc-800 text-zinc-600 cursor-not-allowed' }}"
                                    {{ $alat->stok_tersedia == 0 ? 'disabled' : '' }} title="Tambah ke Keranjang">
                                    <i class="fas fa-cart-plus text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <div
                            class="w-24 h-24 bg-zinc-900 rounded-full flex items-center justify-center mx-auto mb-6 text-zinc-700 animate-pulse">
                            <i class="fas fa-search text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white font-alkatra mb-2">Tidak ada alat di kategori ini</h3>
                        <p class="text-gray-500">Coba pilih kategori lain atau lihat semua alat.</p>
                        <a href="{{ route('pinjamalat.index') }}"
                            class="inline-block mt-4 text-[#56b949] hover:underline font-bold">Lihat Semua</a>
                    </div>
                @endforelse
            </div>
        </main>
    </div>

    <!-- Script AJAX Tambah Keranjang -->
    <script>
        function tambahKeKeranjang(id, nama) {
            fetch("{{ route('keranjang.tambah') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        alat_id: id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: nama + ' telah masuk keranjang.',
                            showConfirmButton: false,
                            timer: 1500,
                            background: '#18181b',
                            color: '#fff',
                            confirmButtonColor: '#56b949'
                        }).then(() => {
                            location.reload(); // Refresh untuk update badge keranjang
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: data.message,
                            background: '#18181b',
                            color: '#fff',
                            confirmButtonColor: '#56b949'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Terjadi kesalahan sistem.',
                        background: '#18181b',
                        color: '#fff'
                    });
                });
        }
    </script>
@endsection
