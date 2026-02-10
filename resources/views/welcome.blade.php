@extends('layouts.app')

@section('title', 'EquipGo - Petualangan Juara')

@section('styles')
    <style>
        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(86, 185, 73, 0.3);
        }

        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #56b949 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-overlay {
            background: linear-gradient(to bottom, rgba(9, 9, 11, 0.3), rgba(9, 9, 11, 1));
        }
    </style>
@endsection

@section('content')
    <header class="navbar-fixed fixed top-0 w-full z-50 border-b border-white/5" data-aos="fade-down" data-aos-duration="1000">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 group">
                <img src="{{ asset('storage/icon/mountain1.png') }}" alt="EquipGo Logo"
                    class="w-10 h-10 group-hover:rotate-12 transition-transform duration-500">
                <span class="text-2xl font-bold font-alkatra tracking-tight">
                    Equip<span class="text-[#56b949]">Go</span>
                </span>
            </a>

            <nav class="hidden md:flex gap-8 items-center">
                <a href="#home" class="font-alatsi text-sm hover:text-[#56b949] transition-colors">Home</a>
                <a href="#katalog" class="font-alatsi text-sm hover:text-[#56b949] transition-colors">Katalog</a>
                <a href="#fitur" class="font-alatsi text-sm hover:text-[#56b949] transition-colors">Fitur</a>
                <a href="#tentang" class="font-alatsi text-sm hover:text-[#56b949] transition-colors">Tentang</a>
            </nav>

            <div class="flex items-center gap-4">
                <a href="/cart" class="relative p-2 hover:text-[#56b949] transition-colors">
                    <i class="fas fa-shopping-bag text-lg"></i>
                    <span
                        class="absolute top-0 right-0 w-4 h-4 bg-[#ff9f43] text-black text-[10px] font-bold rounded-full flex items-center justify-center">0</span>
                </a>
                <a href="/login"
                    class="hidden md:block bg-white text-black font-alkatra font-bold px-6 py-2 rounded-full hover:bg-[#56b949] hover:text-white transition-all shadow-lg shadow-[#56b949]/20">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <section id="home" class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
                class="w-full h-full object-cover opacity-60" alt="Camping Background">
            <div class="hero-overlay absolute inset-0"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center md:text-left">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#ff9f43]/10 border border-[#ff9f43]/30 mb-6 backdrop-blur-sm"
                    data-aos="fade-up">
                    <span class="w-2 h-2 rounded-full bg-[#ff9f43] animate-pulse"></span>
                    <span class="text-[#ff9f43] text-xs font-bold font-alatsi tracking-wide uppercase">Partner Petualangan
                        No. 1</span>
                </div>

                <h1 class="font-alkatra font-bold text-5xl md:text-7xl leading-tight mb-6" data-aos="fade-up"
                    data-aos-delay="100">
                    Petualangan Juara, <br>
                    <span class="text-[#56b949]">Harga Bersahabat.</span>
                </h1>

                <p class="font-alatsi text-gray-300 text-lg md:text-xl mb-10 leading-relaxed max-w-2xl" data-aos="fade-up"
                    data-aos-delay="200">
                    EquipGo hadir untuk Anda yang menginginkan peralatan outdoor berkualitas standar pendaki juara. Tangguh
                    di gunung, aman di dompet.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start" data-aos="fade-up"
                    data-aos-delay="300">
                    <a href="#katalog"
                        class="group bg-[#56b949] text-black font-alkatra font-bold text-lg px-8 py-4 rounded-full hover:bg-[#459a3b] transition-all shadow-[0_0_20px_rgba(86,185,73,0.4)] flex items-center justify-center gap-2">
                        Sewa Sekarang
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#tentang"
                        class="bg-white/5 backdrop-blur-sm border border-white/10 text-white font-alkatra font-bold text-lg px-8 py-4 rounded-full hover:bg-[#ff9f43]/10 hover:border-[#ff9f43] hover:text-[#ff9f43] transition-all flex items-center justify-center">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="katalog" class="py-24 bg-zinc-950">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4" data-aos="fade-up">
                <div>
                    <h2 class="font-alkatra font-bold text-4xl md:text-5xl mb-2">Peralatan <span
                            class="text-[#56b949]">Terbaik</span></h2>
                    <p class="font-alatsi text-gray-400">Pilihan favorit para pendaki bulan ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group bg-zinc-900 rounded-2xl p-4 hover-lift border border-zinc-800 hover:border-[#56b949]/30 relative flex flex-col h-full"
                    data-aos="fade-up" data-aos-delay="0">
                    <div
                        class="absolute top-6 right-6 bg-[#ff9f43] text-black text-[10px] font-bold px-3 py-1 rounded-sm z-10 font-alatsi tracking-wider uppercase shadow-lg shadow-[#ff9f43]/20">
                        POPULER
                    </div>

                    <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1504851149312-7a075b496cc7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            alt="Tenda">
                    </div>

                    <div class="flex flex-col flex-grow">
                        <h3
                            class="font-alkatra font-bold text-xl mb-1 text-white group-hover:text-[#56b949] transition-colors">
                            Tenda Dome 4P</h3>
                        <p class="font-alatsi text-xs text-gray-500 mb-6">Double Layer, Waterproof</p>

                        <div class="mt-auto flex items-center justify-between">
                            <span class="font-alkatra font-bold text-[#56b949] text-xl">Rp 50rb<span
                                    class="text-xs text-gray-500 font-normal">/hari</span></span>
                            <button
                                class="w-9 h-9 rounded-full bg-[#56b949] text-black flex items-center justify-center hover:bg-white transition-all shadow-lg hover:shadow-[#56b949]/50 transform hover:scale-110">
                                <i class="fas fa-plus text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="group bg-zinc-900 rounded-2xl p-4 hover-lift border border-zinc-800 hover:border-[#56b949]/30 relative flex flex-col h-full"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            alt="Carrier">
                    </div>
                    <div class="flex flex-col flex-grow">
                        <h3
                            class="font-alkatra font-bold text-xl mb-1 text-white group-hover:text-[#56b949] transition-colors">
                            Carrier 60L</h3>
                        <p class="font-alatsi text-xs text-gray-500 mb-6">Backsystem Nyaman</p>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="font-alkatra font-bold text-[#56b949] text-xl">Rp 35rb<span
                                    class="text-xs text-gray-500 font-normal">/hari</span></span>
                            <button
                                class="w-9 h-9 rounded-full bg-[#56b949] text-black flex items-center justify-center hover:bg-white transition-all shadow-lg hover:shadow-[#56b949]/50 transform hover:scale-110">
                                <i class="fas fa-plus text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="group bg-zinc-900 rounded-2xl p-4 hover-lift border border-zinc-800 hover:border-[#56b949]/30 relative flex flex-col h-full"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1571772996211-2f02c9727629?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            alt="SB">
                    </div>
                    <div class="flex flex-col flex-grow">
                        <h3
                            class="font-alkatra font-bold text-xl mb-1 text-white group-hover:text-[#56b949] transition-colors">
                            Sleeping Bag</h3>
                        <p class="font-alatsi text-xs text-gray-500 mb-6">Polar Bulu, Hangat</p>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="font-alkatra font-bold text-[#56b949] text-xl">Rp 15rb<span
                                    class="text-xs text-gray-500 font-normal">/hari</span></span>
                            <button
                                class="w-9 h-9 rounded-full bg-[#56b949] text-black flex items-center justify-center hover:bg-white transition-all shadow-lg hover:shadow-[#56b949]/50 transform hover:scale-110">
                                <i class="fas fa-plus text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="group bg-zinc-900 rounded-2xl p-4 hover-lift border border-zinc-800 hover:border-[#56b949]/30 relative flex flex-col h-full"
                    data-aos="fade-up" data-aos-delay="300">
                    <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1506956191951-7a88da4435e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            alt="Kompor">
                    </div>
                    <div class="flex flex-col flex-grow">
                        <h3
                            class="font-alkatra font-bold text-xl mb-1 text-white group-hover:text-[#56b949] transition-colors">
                            Kompor Windproof</h3>
                        <p class="font-alatsi text-xs text-gray-500 mb-6">Api Stabil, Hemat Gas</p>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="font-alkatra font-bold text-[#56b949] text-xl">Rp 20rb<span
                                    class="text-xs text-gray-500 font-normal">/hari</span></span>
                            <button
                                class="w-9 h-9 rounded-full bg-[#56b949] text-black flex items-center justify-center hover:bg-white transition-all shadow-lg hover:shadow-[#56b949]/50 transform hover:scale-110">
                                <i class="fas fa-plus text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center" data-aos="fade-up" data-aos-delay="100">
                <a href="#"
                    class="inline-flex items-center gap-3 px-8 py-3 rounded-full border-2 border-[#ff9f43] text-[#ff9f43] font-bold font-alkatra text-lg tracking-wide hover:bg-[#ff9f43] hover:text-black transition-all duration-300 hover:shadow-[0_0_20px_rgba(255,159,67,0.4)] group">
                    Lihat Semua Katalog
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

        </div>
    </section>

    <section id="fitur" class="py-24 bg-zinc-900 border-y border-zinc-800">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-[#56b949] font-alatsi text-sm font-bold tracking-wider uppercase mb-2 block">Kenapa
                    Memilih Kami?</span>
                <h2 class="font-alkatra font-bold text-4xl md:text-5xl text-white">Lebih Dari Sekadar <span
                        class="text-[#56b949]">Sewa</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-zinc-950 border border-zinc-800 hover:border-[#ff9f43] transition-all group"
                    data-aos="fade-up" data-aos-delay="0">
                    <div
                        class="w-14 h-14 rounded-2xl bg-[#ff9f43]/10 flex items-center justify-center text-[#ff9f43] text-2xl mb-6 group-hover:bg-[#ff9f43] group-hover:text-black transition-colors">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h3 class="font-alkatra font-bold text-2xl mb-3">Terjamin Steril</h3>
                    <p class="font-alatsi text-gray-400 leading-relaxed">
                        Peralatan dicuci dan disemprot disinfektan setelah dipakai. Bersih seperti baru, siap menemani
                        perjalananmu.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-zinc-950 border border-zinc-800 hover:border-[#ff9f43] transition-all group"
                    data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="w-14 h-14 rounded-2xl bg-[#ff9f43]/10 flex items-center justify-center text-[#ff9f43] text-2xl mb-6 group-hover:bg-[#ff9f43] group-hover:text-black transition-colors">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h3 class="font-alkatra font-bold text-2xl mb-3">Harga Kawan</h3>
                    <p class="font-alatsi text-gray-400 leading-relaxed">
                        Kualitas sultan, harga anak kosan. Kami paham budget pendakian, jadi kami berikan harga terbaik.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-zinc-950 border border-zinc-800 hover:border-[#ff9f43] transition-all group"
                    data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="w-14 h-14 rounded-2xl bg-[#ff9f43]/10 flex items-center justify-center text-[#ff9f43] text-2xl mb-6 group-hover:bg-[#ff9f43] group-hover:text-black transition-colors">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="font-alkatra font-bold text-2xl mb-3">24/7 Support</h3>
                    <p class="font-alatsi text-gray-400 leading-relaxed">
                        Bingung cara pasang tenda? Ada kendala alat? Tim teknis kami siap memandu kapanpun dimanapun.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-24 bg-zinc-950 relative overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="w-full lg:w-1/2 relative group" data-aos="fade-right">
                    <div
                        class="absolute inset-0 bg-[#56b949] rounded-3xl rotate-3 opacity-20 group-hover:rotate-6 transition-transform duration-500">
                    </div>
                    <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                        alt="Tentang EquipGo"
                        class="relative rounded-3xl shadow-2xl w-full object-cover transition-all duration-500">
                </div>

                <div class="w-full lg:w-1/2" data-aos="fade-left">
                    <h2 class="font-alkatra font-bold text-4xl md:text-5xl mb-6">Tentang <span
                            class="text-[#56b949]">EquipGo</span></h2>
                    <p class="font-alatsi text-gray-400 text-lg leading-relaxed mb-8">
                        Kami bukan sekadar tempat sewa. Kami adalah partner pendakian Anda. EquipGo lahir untuk menjembatani
                        hobi mahal dengan budget masuk akal. Setiap alat yang keluar dari gudang kami, sudah melalui Quality
                        Control ketat.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-5 rounded-xl bg-[#18181b] border border-white/5 shadow-md"
                            data-aos="fade-up" data-aos-delay="100">
                            <div
                                class="w-8 h-8 rounded-full bg-[#ff9f43] flex items-center justify-center text-white text-xs shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="font-alatsi font-bold text-white">Peralatan Outdoor Bermerek</span>
                        </div>

                        <div class="flex items-center gap-4 p-5 rounded-xl bg-[#18181b] border border-white/5 shadow-md"
                            data-aos="fade-up" data-aos-delay="200">
                            <div
                                class="w-8 h-8 rounded-full bg-[#ff9f43] flex items-center justify-center text-white text-xs shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="font-alatsi font-bold text-white">Garansi Tukar Baru</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 relative overflow-hidden" data-aos="zoom-in">
        <div class="absolute inset-0 bg-[#56b949]">
            <div
                class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10">
            </div>
        </div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="font-alkatra font-bold text-4xl md:text-6xl text-zinc-950 mb-8" data-aos="fade-up">Siap Menaklukkan
                Puncak?</h2>
            <a href="/login"
                class="inline-block bg-zinc-950 text-white font-alkatra font-bold text-xl px-12 py-5 rounded-full hover:bg-white hover:text-[#56b949] transition-all shadow-2xl hover:scale-105"
                data-aos="fade-up" data-aos-delay="100">
                Gas Login Sekarang! <i class="fas fa-bolt ml-2 text-[#56b949]"></i>
            </a>
        </div>
    </section>

    <footer class="bg-zinc-950 pt-16 pb-8 border-t border-zinc-900" data-aos="fade-up">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <span class="text-3xl font-bold font-alkatra tracking-tight block mb-4">
                        Equip<span class="text-[#56b949]">Go</span>
                    </span>
                    <p class="font-alatsi text-gray-500 max-w-sm">
                        Platform penyewaan alat outdoor terpercaya. Membantu petualang Indonesia menikmati alam dengan aman
                        dan nyaman.
                    </p>
                </div>

                <div>
                    <h4 class="font-alkatra font-bold text-xl mb-6 text-white">Menu</h4>
                    <ul class="space-y-3 font-alatsi text-gray-400">
                        <li><a href="#" class="hover:text-[#56b949] transition-colors">Katalog</a></li>
                        <li><a href="#" class="hover:text-[#56b949] transition-colors">Cara Sewa</a></li>
                        <li><a href="#" class="hover:text-[#56b949] transition-colors">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-alkatra font-bold text-xl mb-6 text-white">Kontak</h4>
                    <div class="flex gap-4">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-zinc-900 flex items-center justify-center hover:bg-[#56b949] hover:text-white transition-all text-gray-400">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-zinc-900 flex items-center justify-center hover:bg-[#56b949] hover:text-white transition-all text-gray-400">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-zinc-900 flex items-center justify-center hover:bg-[#56b949] hover:text-white transition-all text-gray-400">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="border-t border-zinc-900 pt-8 text-center md:text-left flex flex-col md:flex-row justify-between items-center font-alatsi text-sm text-gray-600">
                <p>&copy; 2024 EquipGo. All rights reserved.</p>
                <p class="mt-2 md:mt-0">Dibuat dengan <i class="fas fa-heart text-[#ff9f43] mx-1"></i> untuk Petualang</p>
            </div>
        </div>
    </footer>
@endsection
