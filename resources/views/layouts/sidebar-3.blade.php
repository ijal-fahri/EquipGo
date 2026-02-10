<header
    class="fixed top-0 left-0 w-full z-50 bg-zinc-900/90 backdrop-blur-md border-b border-zinc-800 transition-all duration-300">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <a href="/" class="flex items-center gap-2 group">
            <span class="text-2xl font-bold tracking-tighter text-white">
                <span class="text-[#56b949]">EQUIP</span>GO
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-8">
            <a href="{{ route('peminjam.dashboard') }}"
                class="text-sm font-bold font-alatsi transition-colors {{ request()->routeIs('peminjam.dashboard') ? 'text-[#56b949]' : 'text-gray-400 hover:text-white' }}">
                Dashboard
            </a>

            <a href="{{ route('pinjamalat.index') }}"
                class="text-sm font-bold font-alatsi transition-colors {{ request()->routeIs('pinjamalat.*') ? 'text-[#56b949]' : 'text-gray-400 hover:text-white' }}">
                Katalog Alat
            </a>

            <a href="#" class="text-sm font-bold font-alatsi text-gray-400 hover:text-white transition-colors">
                Riwayat Saya
            </a>
        </nav>

        <div class="flex items-center gap-6">
            <!-- Keranjang dengan Badge Dinamis -->
            <a href="{{ route('keranjang.index') }}"
                class="relative text-gray-400 hover:text-[#ff9f43] transition-colors group">
                <i class="fas fa-shopping-bag text-lg"></i>
                @if (session('cart') && count(session('cart')) > 0)
                    <span id="cart-badge"
                        class="absolute -top-2 -right-2 w-5 h-5 bg-[#ff9f43] text-black text-[10px] font-bold rounded-full flex items-center justify-center animate-bounce">
                        {{ count(session('cart')) }}
                    </span>
                @endif
            </a>

            <div class="h-6 w-px bg-zinc-700 hidden md:block"></div>

            <div class="flex items-center gap-3 group relative cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-white font-alkatra">
                        {{ Auth::user()->name ?? Auth::user()->username }}</p>
                    <p class="text-[10px] text-[#56b949] uppercase font-bold tracking-wider font-alatsi text-right">
                        Peminjam</p>
                </div>
                <div
                    class="w-10 h-10 rounded-full bg-zinc-800 border border-zinc-600 flex items-center justify-center overflow-hidden text-gray-400 group-hover:border-[#56b949] group-hover:text-[#56b949] transition-all">
                    <i class="fas fa-user"></i>
                </div>

                <div
                    class="absolute top-full right-0 mt-4 w-48 bg-zinc-900 border border-zinc-800 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right">
                    <div class="p-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="button" id="logoutButton"
                                class="flex items-center gap-3 w-full px-4 py-3 text-red-500 hover:bg-red-500/10 rounded-lg transition-all font-medium font-alatsi text-sm">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
