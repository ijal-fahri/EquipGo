<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EquipGo - Petualangan Juara')</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/icon/mountain1.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- CSS & Fonts -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Fonts (Penting untuk tampilan font Euphoria/Alatsi) -->
    <link href="https://fonts.googleapis.com/css2?family=Satisfy&family=Plus+Jakarta+Sans:wght@400;600;800&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        /* Global Custom Styles */
        .font-euphoria { font-family: 'Satisfy', cursive; }
        .font-alatsi { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-alkatra { font-family: 'Outfit', sans-serif; }

        .text-shadow { text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6); }

        /* Navbar Blur Effect */
        .navbar-fixed {
            background-color: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #09090b; }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #56b949; }

        /* Tempat untuk style khusus per halaman */
        @yield('styles')
    </style>
</head>

<body class="bg-zinc-950 text-white overflow-x-hidden">
    <!-- Konten Utama -->
    <main>
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.iconify.design/3/3.1.1/iconify.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800, // Durasi animasi (ms)
            once: true,    // Animasi hanya berjalan sekali saat scroll ke bawah
            offset: 100,   // Jarak trigger animasi dari bawah layar
        });
    </script>
    
    <!-- App Logic JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Stack untuk script tambahan per halaman -->
    @stack('scripts')
</body>

</html>