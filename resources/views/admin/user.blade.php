@extends('layouts.app')

@section('title', 'Manajemen User - EquipGo')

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
                    <h1 class="text-3xl font-bold font-alkatra text-white">Manajemen User</h1>
                    <p class="text-gray-400 mt-1">Kelola data pengguna, petugas, dan administrator.</p>
                </div>
                <button onclick="toggleModalUser()" class="bg-[#56b949] hover:bg-[#46a33b] text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-[#56b949]/20 flex items-center gap-2 group">
                    <i class="fas fa-user-plus group-hover:scale-110 transition-transform"></i> Tambah User
                </button>
            </div>

            <!-- Tabel Card -->
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-delay="100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 border-b border-zinc-800 text-sm font-alatsi uppercase tracking-wider">
                                <th class="py-4 px-4 font-medium">ID</th>
                                <th class="py-4 px-4 font-medium">Nama Lengkap</th>
                                <th class="py-4 px-4 font-medium">Username</th>
                                <th class="py-4 px-4 font-medium text-center">Role</th>
                                <th class="py-4 px-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-alatsi">
                            @foreach ($users as $user)
                            <tr class="group hover:bg-zinc-800/50 transition-colors border-b border-zinc-800/50 last:border-0">
                                <td class="py-4 px-4 text-gray-500">#{{ $user->id }}</td>
                                <td class="py-4 px-4 text-white font-bold">{{ $user->nama }}</td>
                                <td class="py-4 px-4 text-gray-300">{{ $user->username }}</td>
                                <td class="py-4 px-4 text-center">
                                    @if($user->role == 1)
                                        <span class="bg-red-500/10 text-red-500 border border-red-500/20 text-xs px-3 py-1 rounded-full font-bold">Admin</span>
                                    @elseif($user->role == 2)
                                        <span class="bg-blue-500/10 text-blue-500 border border-blue-500/20 text-xs px-3 py-1 rounded-full font-bold">Petugas</span>
                                    @else
                                        <span class="bg-zinc-700/50 text-gray-300 border border-zinc-600 text-xs px-3 py-1 rounded-full font-bold">Peminjam</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button onclick="toggleModalEditUser(
                                            {{ $user->id }}, 
                                            '{{ $user->nama }}', 
                                            '{{ $user->username }}', 
                                            {{ $user->role }}
                                        )" class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 hover:bg-blue-500 hover:text-white transition-all flex items-center justify-center">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" onclick="konfirmasiHapus({{ $user->id }}, '{{ route('user.destroy', $user->id) }}', 'User {{ $user->username }}')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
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

    <!-- Modal Tambah User -->
    <div id="modalUser" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden items-center justify-center z-50 transition-all opacity-0">
        <div class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl shadow-2xl w-full max-w-lg transform scale-95 transition-all max-h-[90vh] overflow-y-auto custom-scrollbar">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white font-alkatra">Tambah User Baru</h2>
                <button onclick="toggleModalUser()" class="text-gray-500 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all placeholder-gray-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Username</label>
                        <input type="text" name="username" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all placeholder-gray-600">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                            <input type="password" name="password" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Role</label>
                        <select name="role" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                            <option value="1">Administrator</option>
                            <option value="2">Petugas</option>
                            <option value="3" selected>Peminjam</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="toggleModalUser()" class="px-5 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-white rounded-xl transition-all font-medium">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#56b949] hover:bg-[#46a33b] text-white rounded-xl transition-all font-bold shadow-lg shadow-[#56b949]/20">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div id="modalEditUser" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden items-center justify-center z-50 transition-all opacity-0">
        <div class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl shadow-2xl w-full max-w-lg transform scale-95 transition-all max-h-[90vh] overflow-y-auto custom-scrollbar">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white font-alkatra">Edit Data User</h2>
                <button onclick="toggleModalEditUser()" class="text-gray-500 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="formEditUser" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Username</label>
                        <input type="text" name="username" id="edit_username" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Password <span class="text-xs text-gray-500 italic">(Kosongkan jika tidak ingin mengubah)</span></label>
                        <input type="password" name="password" class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all placeholder-gray-600" placeholder="••••••••">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Role</label>
                        <select name="role" id="edit_role" required class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-xl text-white focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all">
                            <option value="1">Administrator</option>
                            <option value="2">Petugas</option>
                            <option value="3">Peminjam</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="toggleModalEditUser()" class="px-5 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-white rounded-xl transition-all font-medium">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#56b949] hover:bg-[#46a33b] text-white rounded-xl transition-all font-bold shadow-lg shadow-[#56b949]/20">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection