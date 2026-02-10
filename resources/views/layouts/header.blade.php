<header
    class="bg-zinc-900/80 backdrop-blur-md border-b border-zinc-800 h-20 flex items-center justify-between px-6 sticky top-0 z-40">
    <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none hover:text-[#56b949] transition-colors">
        <i class="fas fa-bars text-2xl"></i>
    </button>

    <div class="hidden md:block">
        <h2 class="text-xl font-bold text-white font-alkatra">
            Halo, <span class="text-[#56b949]">{{ Auth::user()->name ?? 'Guest' }}</span>! 👋
        </h2>
        <p class="text-xs text-gray-500 font-alatsi">
            @if (Auth::user()->role == 1)
                Administrator Panel
            @elseif(Auth::user()->role == 2)
                Petugas Panel
            @else
                Peminjam Area
            @endif
        </p>
    </div>

    <div class="flex items-center gap-4">
        <div class="flex items-center gap-3 pl-4 border-l border-zinc-700">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold text-white font-alkatra">{{ Auth::user()->username }}</p>
                <p class="text-[10px] text-[#56b949] uppercase font-bold tracking-wider font-alatsi">
                    {{ Auth::user()->role == 1 ? 'Admin' : (Auth::user()->role == 2 ? 'Petugas' : 'Member') }}
                </p>
            </div>
            <div
                class="w-10 h-10 rounded-full bg-zinc-800 border border-zinc-600 flex items-center justify-center overflow-hidden text-gray-400 group hover:border-[#ff9f43] transition-colors">
                <i class="fas fa-user group-hover:text-[#ff9f43] transition-colors"></i>
            </div>
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('-translate-x-full');
    });
</script>
