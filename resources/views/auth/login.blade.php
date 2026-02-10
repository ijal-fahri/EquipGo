@extends('layouts.app')

@section('title', 'Login - EquipGo')

@section('content')
<!-- Background Section -->
<div class="relative min-h-screen flex items-center justify-center bg-zinc-950 overflow-hidden">
    
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/icon/haha.jpg') }}" class="w-full h-full object-cover opacity-100" alt="Background">
        <!-- Overlay dibuat sedikit lebih gelap dan blur agar teks mudah dibaca -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-[3px]"></div> 
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-sm px-4" data-aos="zoom-in" data-aos-duration="800">
        <!-- Card Container dengan Border Glow halus saat hover -->
        <div class="bg-zinc-900/90 backdrop-blur-md border border-zinc-800 p-8 rounded-3xl shadow-2xl transition-all duration-300 hover:border-[#ff9f43]/30 hover:shadow-[0_0_40px_rgba(86,185,73,0.1)] group">
            
            <!-- Logo & Header -->
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center gap-2 mb-3 group-hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('storage/icon/mountain1.png') }}" alt="Logo" class="w-8 h-8">
                    <span class="text-3xl font-bold font-alkatra tracking-tight text-white">
                        Equip<span class="text-[#56b949]">Go</span>
                    </span>
                </a>
                <p class="font-alatsi text-gray-400 text-sm">Masuk untuk memulai petualangan.</p>
            </div>

            <!-- Form -->
            <form method="POST" action="/login" class="space-y-5">
                @csrf
                
                <!-- Username -->
                <div>
                    <label class="block mb-2 font-alatsi text-sm font-medium text-gray-300 ml-1">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <input type="text" name="username" 
                            class="w-full pl-10 pr-4 py-3 bg-zinc-950/50 border border-zinc-700 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all font-alatsi text-sm" 
                            placeholder="Username Anda" required>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-2 font-alatsi text-sm font-medium text-gray-300 ml-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                            <i class="fas fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password" 
                            class="w-full pl-10 pr-4 py-3 bg-zinc-950/50 border border-zinc-700 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-[#56b949] focus:ring-1 focus:ring-[#56b949] transition-all font-alatsi text-sm" 
                            placeholder="••••••••" required>
                    </div>
                </div>

                <!-- Button -->
                <button type="submit" 
                    class="w-full bg-[#56b949] hover:bg-[#46a33b] text-white font-bold font-alkatra py-3 rounded-xl transition-all mt-4 shadow-lg hover:shadow-[#56b949]/30 transform hover:-translate-y-1 flex items-center justify-center gap-2 group-btn">
                    Login Sekarang
                    <i class="fas fa-arrow-right text-sm transition-transform group-btn-hover:translate-x-1"></i>
                </button>
            </form>

            <!-- Footer Link -->
            <div class="mt-8 text-center border-t border-zinc-800 pt-6">
                <a href="/" class="text-sm font-alatsi text-gray-500 hover:text-[#ff9f43] transition-colors inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left text-xs"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <!-- Dekorasi Blur (Aksen Oranye & Hijau) -->
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#ff9f43]/10 rounded-full blur-3xl -z-10 animate-pulse"></div>
        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-[#56b949]/10 rounded-full blur-3xl -z-10 animate-pulse" style="animation-delay: 1s;"></div>
    </div>
</div>
@endsection