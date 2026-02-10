<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-zinc-900 border-r border-zinc-800 transition-transform duration-300 transform md:translate-x-0 -translate-x-full" id="sidebar">
    <div class="flex items-center justify-center h-20 border-b border-zinc-800">
        <a href="/" class="flex items-center gap-2 group">
            <span class="text-2xl font-bold tracking-tighter text-white">
                <span class="text-[#56b949]">EQUIP</span>GO
            </span>
        </a>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 font-alatsi">Administrator</p>

        <!-- Dashboard Link -->
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#56b949] text-white shadow-lg shadow-[#56b949]/20' : 'text-gray-400 hover:bg-[#ff9f43]/10 hover:text-[#ff9f43]' }}">
            <i class="fas fa-home text-lg"></i>
            <span class="font-medium font-alatsi">Dashboard</span>
        </a>

        <!-- Kelola Kategori -->
        <a href="{{ route('kategori.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('kategori.*') ? 'bg-[#56b949] text-white shadow-lg shadow-[#56b949]/20' : 'text-gray-400 hover:bg-[#ff9f43]/10 hover:text-[#ff9f43]' }}">
            <i class="fas fa-tags text-lg"></i>
            <span class="font-medium font-alatsi">Kategori</span>
        </a>

        <!-- Alat -->
        <a href="{{ route('alat.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('alat.*') ? 'bg-[#56b949] text-white shadow-lg shadow-[#56b949]/20' : 'text-gray-400 hover:bg-[#ff9f43]/10 hover:text-[#ff9f43]' }}">
            <i class="fas fa-campground text-lg"></i>
            <span class="font-medium font-alatsi">Alat</span>
        </a>

        <!-- User -->
        <a href="{{ route('user.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('user.*') ? 'bg-[#56b949] text-white shadow-lg shadow-[#56b949]/20' : 'text-gray-400 hover:bg-[#ff9f43]/10 hover:text-[#ff9f43]' }}">
            <i class="fas fa-users text-lg"></i>
            <span class="font-medium font-alatsi">User</span>
        </a>

        <a href="{{ route('datapeminjaman.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('datapeminjaman.*') ? 'bg-[#56b949] text-white shadow-lg shadow-[#56b949]/20' : 'text-gray-400 hover:bg-[#ff9f43]/10 hover:text-[#ff9f43]' }}">
            <i class="fas fa-calendar-check text-lg"></i>
            <span class="font-medium font-alatsi">Peminjaman</span>
        </a>

        <a href="{{ route('datapengembalian.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('datapengembalian.*') ? 'bg-[#56b949] text-white shadow-lg shadow-[#56b949]/20' : 'text-gray-400 hover:bg-[#ff9f43]/10 hover:text-[#ff9f43]' }}">
            <i class="fas fa-calendar-check text-lg"></i>
            <span class="font-medium font-alatsi">Pengembalian</span>
        </a>

    </nav>

    <div class="p-4 border-t border-zinc-800">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <!-- Tambahkan id="logoutButton" di sini -->
            <button type="submit" id="logoutButton" class="flex items-center justify-center gap-3 w-full px-4 py-3 text-red-500 bg-red-500/10 hover:bg-red-500 hover:text-white rounded-xl transition-all font-medium font-alatsi group">
                <i class="fas fa-sign-out-alt group-hover:rotate-180 transition-transform"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>