@extends('layouts.app')

@section('title', 'Alat Admin - EquipGo')

@section('content')
<div class="flex min-h-screen bg-zinc-950 font-alatsi">
    @include('layouts.sidebar-1')

    <div class="flex-1 md:ml-64 flex flex-col transition-all duration-300">
        @include('layouts.header')

        <main class="flex-1 p-6 overflow-y-auto">
            
            <!-- Notifikasi Error (Validasi) -->
            @if ($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/50 text-red-500 px-6 py-4 rounded-xl shadow-lg flex items-start gap-3" data-aos="fade-down">
                <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                <div>
                    <h4 class="font-bold font-alkatra text-lg">Gagal Menyimpan Data!</h4>
                    <ul class="list-disc list-inside text-sm opacity-90 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <!-- Notifikasi Sukses -->
            @if (session('success'))
            <div class="mb-6 bg-[#56b949]/10 border border-[#56b949]/50 text-[#56b949] px-6 py-4 rounded-xl shadow-lg flex items-center gap-3" data-aos="fade-down">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
            @endif

            <!-- Header Section -->
            <div class="flex justify-between items-center mb-8" data-aos="fade-down">
                <div>
                    <h1 class="text-3xl font-bold font-alkatra text-white">Kelola Alat</h1>
                    <p class="text-gray-400 mt-1">Manajemen inventaris dan stok alat outdoor.</p>
                </div>
                <button onclick="toggleModal()" class="bg-[#56b949] hover:bg-[#46a33b] text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-[#56b949]/20 flex items-center gap-2 group">
                    <i class="fas fa-plus group-hover:rotate-90 transition-transform"></i> Tambah Alat
                </button>
            </div>

            <!-- Tabel Card -->
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-delay="100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 border-b border-zinc-800 text-sm font-alatsi uppercase tracking-wider">
                                <th class="py-4 px-4 font-medium">Foto</th>
                                <th class="py-4 px-4 font-medium">Nama Alat</th>
                                <th class="py-4 px-4 font-medium">Kategori</th>
                                <th class="py-4 px-4 font-medium">Harga Sewa</th>
                                <th class="py-4 px-4 font-medium text-center">Stok (Ada/Total)</th>
                                <th class="py-4 px-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-alatsi">
                            @foreach ($alats as $alat)
                            <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50 last:border-0">
                                <td class="py-4 px-4">
                                    <div class="w-12 h-12 rounded-lg overflow-hidden border border-zinc-700 bg-zinc-800 group-hover:border-[#56b949] transition-colors">
                                        @if ($alat->foto_alat)
                                            <img src="{{ asset('storage/' . $alat->foto_alat) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-zinc-600">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-white font-bold">{{ $alat->nama_alat }}</td>
                                <td class="py-4 px-4">
                                    <span class="bg-zinc-800 text-gray-300 text-xs px-3 py-1 rounded-full border border-zinc-700">
                                        {{ $alat->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-[#56b949] font-bold">
                                    Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="{{ $alat->stok_tersedia > 0 ? 'text-blue-400' : 'text-red-500 font-bold' }}">
                                        {{ $alat->stok_tersedia }}
                                    </span>
                                    <span class="text-gray-600">/</span>
                                    <span class="text-gray-400">{{ $alat->stok_total }}</span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Tombol Detail (Baru) -->
                                        <button onclick="toggleModalDetailAlat(
                                            '{{ $alat->nama_alat }}', 
                                            '{{ $alat->kategori->nama_kategori ?? 'Umum' }}', 
                                            `{{ $alat->deskripsi }}`, 
                                            {{ $alat->harga_sewa }}, 
                                            {{ $alat->stok_total }}, 
                                            {{ $alat->stok_tersedia }},
                                            '{{ $alat->foto_alat }}'
                                        )" class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500 hover:text-white transition-all flex items-center justify-center" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <button onclick="toggleModalEdit(
                                            {{ $alat->id }}, 
                                            '{{ $alat->nama_alat }}', 
                                            {{ $alat->kategori_id }}, 
                                            `{{ $alat->deskripsi }}`, 
                                            {{ $alat->harga_sewa }}, 
                                            {{ $alat->stok_total }}, 
                                            {{ $alat->stok_tersedia }}
                                        )" class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 hover:bg-blue-500 hover:text-white transition-all flex items-center justify-center" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        <button type="button" onclick="konfirmasiHapus({{ $alat->id }}, '{{ route('alat.destroy', $alat->id) }}', 'Alat {{ $alat->nama_alat }}')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah Alat -->
    <div id="modalAlat" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden items-center justify-center z-50 transition-all opacity-0">
        <div class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl shadow-2xl w-full max-w-lg transform scale-95 transition-all max-h-[90vh] overflow-y-auto custom-scrollbar">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white font-alkatra">Tambah Alat Baru</h2>
                <button onclick="toggleModal()" class="text-gray-500 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Nama Alat</label>
                        <input type="text" name="nama_alat" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all placeholder-gray-600" placeholder="Contoh: Tenda Dome Eiger">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Kategori</label>
                        <select name="kategori_id" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                            <option value="" class="text-gray-500">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Foto Alat</label>
                        <input type="file" name="foto_alat" class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#56b949]/10 file:text-[#56b949] hover:file:bg-[#56b949]/20 transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all placeholder-gray-600"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Harga Sewa (Per Hari)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">Rp</span>
                            <input type="number" name="harga_sewa" required class="w-full pl-10 pr-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Total Stok</label>
                            <input type="number" name="stok_total" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Stok Tersedia</label>
                            <input type="number" name="stok_tersedia" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="toggleModal()" class="px-5 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-white rounded-xl transition-all font-medium">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#56b949] hover:bg-[#46a33b] text-white rounded-xl transition-all font-bold shadow-lg shadow-[#56b949]/20">Simpan Alat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Alat -->
    <div id="modalEditAlat" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden items-center justify-center z-50 transition-all opacity-0">
        <div class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl shadow-2xl w-full max-w-lg transform scale-95 transition-all max-h-[90vh] overflow-y-auto custom-scrollbar">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white font-alkatra">Edit Data Alat</h2>
                <button onclick="toggleModalEdit()" class="text-gray-500 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="formEditAlat" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Nama Alat</label>
                        <input type="text" name="nama_alat" id="edit_nama_alat" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Kategori</label>
                        <select name="kategori_id" id="edit_kategori_id" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto_alat" class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#56b949]/10 file:text-[#56b949] hover:file:bg-[#56b949]/20 transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Harga Sewa</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">Rp</span>
                            <input type="number" name="harga_sewa" id="edit_harga_sewa" required class="w-full pl-10 pr-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Total Stok</label>
                            <input type="number" name="stok_total" id="edit_stok_total" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Stok Tersedia</label>
                            <input type="number" name="stok_tersedia" id="edit_stok_tersedia" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="toggleModalEdit()" class="px-5 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-white rounded-xl transition-all font-medium">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#56b949] hover:bg-[#46a33b] text-white rounded-xl transition-all font-bold shadow-lg shadow-[#56b949]/20">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal DETAIL Alat (Baru) -->
    <div id="modalDetailAlat" class="fixed inset-0 bg-black/90 backdrop-blur-sm hidden items-center justify-center z-50 transition-all opacity-0">
        <div class="bg-zinc-900 border border-zinc-800 p-0 rounded-2xl shadow-2xl w-full max-w-2xl transform scale-95 transition-all overflow-hidden flex flex-col md:flex-row">
            
            <!-- Kolom Kiri: Foto -->
            <div class="w-full md:w-1/2 bg-zinc-950 flex items-center justify-center border-b md:border-b-0 md:border-r border-zinc-800 relative h-64 md:h-auto group">
                <img id="detail_foto" src="" alt="Foto Alat" class="w-full h-full object-cover">
                <div id="detail_foto_placeholder" class="hidden text-zinc-700 flex-col items-center">
                    <i class="fas fa-image text-4xl mb-2"></i>
                    <span class="text-sm">Tidak ada foto</span>
                </div>
                <!-- Badge Kategori -->
                <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-sm border border-white/10 text-white px-3 py-1 rounded-full text-xs font-bold font-alatsi">
                    <i class="fas fa-tag mr-1 text-[#56b949]"></i> <span id="detail_kategori"></span>
                </div>
            </div>

            <!-- Kolom Kanan: Info -->
            <div class="w-full md:w-1/2 p-8 flex flex-col">
                <div class="flex justify-between items-start mb-4">
                    <h2 id="detail_nama_alat" class="text-3xl font-bold font-alkatra text-white leading-tight">Nama Alat</h2>
                    <button onclick="toggleModalDetailAlat()" class="text-gray-500 hover:text-white transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="mb-6">
                    <p class="text-[#56b949] text-2xl font-bold font-alkatra" id="detail_harga">Rp 0 / Hari</p>
                    <div class="flex items-center gap-2 mt-2 text-sm text-gray-400">
                        <i class="fas fa-box-open"></i>
                        <span id="detail_stok">0 Tersedia</span>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
                    <h4 class="text-sm font-bold text-gray-300 uppercase tracking-wider mb-2">Deskripsi</h4>
                    <p id="detail_deskripsi" class="text-gray-400 text-sm leading-relaxed whitespace-pre-line">
                        Tidak ada deskripsi.
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-zinc-800">
                    <button onclick="toggleModalDetailAlat()" class="w-full py-3 bg-zinc-800 hover:bg-zinc-700 text-white rounded-xl font-bold transition-all">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection