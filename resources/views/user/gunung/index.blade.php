<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Altura</title>

    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=TikTok+Sans:opsz,wght@12..36,300..900&family=Zalando+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
</head>

<body class="bg-alturaGray text-gray-900">

    <!-- NAVBAR -->
    <header id="navbar" class="fixed inset-x-0 top-0 z-50 transition-all duration-300 bg-transparent">
        <div class="max-w-7xl mx-auto px-6 md:px-8 py-5 flex items-center justify-between">

            <a href="/" class="flex items-center gap-2">
                <img src="/storage/logo/altura-logomark.png" class="w-8 h-8 object-contain mix-blend-difference" alt="Altura">
                <span id="logo-text" class="text-white text-2xl font-medium mix-blend-difference">Altura</span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-10">
                <a href="#gunung" class="text-white hover:opacity-80">Gunung</a>
                <a href="#artikel" class="text-white hover:opacity-80">Artikel</a>
                <a href="#" class="text-white hover:opacity-80">Komunitas</a>
            </nav>

            <!-- Desktop CTA -->
            <a href="#" class="hidden md:inline-block bg-white/20 text-white px-8 py-4 rounded-full backdrop-blur-md hover:bg-white/30 transition">
                Ikuti Komunitas
            </a>

            <!-- Mobile burger -->
            <button id="menu-btn" class="md:hidden p-2">
                <svg id="burger-open" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                </svg>
                <svg id="burger-close" class="w-6 h-6 text-white hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </header>

    <!-- MOBILE MENU (DI LUAR HEADER!!) -->
    <div id="mobile-menu" class="hidden">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40"></div>

        <div class="fixed top-0 right-0 w-3/4 max-w-xs h-full bg-white z-50 p-6 flex flex-col gap-6">
            <button id="mobile-close" class="self-end text-2xl">×</button>

            <a href="#gunung" class="text-gray-900 text-lg font-medium">Gunung</a>
            <a href="#artikel" class="text-gray-900 text-lg font-medium">Artikel</a>
            <a href="#" class="text-gray-900 text-lg font-medium">Komunitas</a>

            <a href="#" class="mt-4 bg-black text-white text-center py-3 rounded-full">
                Ikuti Komunitas
            </a>
        </div>
    </div>
    <script>
    const navbar = document.getElementById('navbar');
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const burgerOpen = document.getElementById('burger-open');
    const burgerClose = document.getElementById('burger-close');
    const mobileClose = document.getElementById('mobile-close');

    document.addEventListener('scroll', () => {
        if (window.scrollY > 80) {
            navbar.classList.add('bg-white/90', 'backdrop-blur-md', 'shadow-md');
            navbar.querySelectorAll('a, #logo-text').forEach(el => {
                el.classList.remove('text-white');
                el.classList.add('text-gray-900');
            });
            burgerOpen.classList.replace('text-white', 'text-gray-900');
            burgerClose.classList.replace('text-white', 'text-gray-900');
        } else {
            navbar.classList.remove('bg-white/90', 'backdrop-blur-md', 'shadow-md');
            navbar.querySelectorAll('a, #logo-text').forEach(el => {
                el.classList.remove('text-gray-900');
                el.classList.add('text-white');
            });
            burgerOpen.classList.replace('text-gray-900', 'text-white');
            burgerClose.classList.replace('text-gray-900', 'text-white');
        }
    });

    menuBtn.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden');

        burgerOpen.classList.toggle('hidden', !isHidden);
        burgerClose.classList.toggle('hidden', isHidden);
    });

    mobileClose.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        burgerOpen.classList.remove('hidden');
        burgerClose.classList.add('hidden');
    });

    document.querySelector('#mobile-menu > div.fixed')?.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        burgerOpen.classList.remove('hidden');
        burgerClose.classList.add('hidden');
    });
    </script>

    <!-- HERO -->
    <section class="relative h-[100vh] bg-cover bg-center" style="background-image: url('/storage/image2.jpg');">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-transparent"></div>

        <div class="relative z-10 flex flex-col justify-center items-center text-center h-full px-4 md:px-6">
            <h1 class="text-4xl md:text-7xl font-medium text-white leading-tight">
                Ayo Eksplorasi<br>Gunung Bersama!
            </h1>

            <p class="text-white/90 text-[14px] md:text-[16px] mt-6 max-w-2xl">
                Dapatkan informasi real-time tentang cuaca, jalur, dan status pendakian gunung favoritmu.
            </p>

            <!-- POPULER -->
            <div class="flex flex-wrap justify-center gap-4 md:gap-6 mt-6 text-white text-lg md:text-xl font-medium">
                <span class="opacity-90 w-full md:w-auto text-center md:text-left">Populer :</span>

                @php
                    $populer = [
                        ['id' => 17, 'nama' => 'Gn. Rinjani'],
                        ['id' => 18, 'nama' => 'Gn. Gede'],
                        ['id' => 19, 'nama' => 'Gn. Prau'],
                        ['id' => 20, 'nama' => 'Gn. Papandayan'],
                    ];
                @endphp

                @foreach($populer as $p)
                    <a href="{{ route('user.gunung.show', $p['id']) }}" class="relative pb-1 hover:opacity-80">
                        {{ $p['nama'] }}
                        <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION: TEMUKAN GUNUNGMU -->
    <section id="gunung" class="max-w-7xl mx-auto px-6 md:px-8 py-16">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12">

            <div>
                <p class="text-gray-600 text-lg mb-2 tracking-tight" style="font-family: 'Zalando Sans';">
                    Gunung
                </p>
                <h1 class="text-4xl md:text-6xl font-light tracking-tight" style="font-family: 'Zalando Sans';">
                    Temukan Gunungmu
                </h1>
            </div>

            <p class="max-w-md text-gray-600 text-lg mt-4 md:mt-0" style="font-family: 'Zalando Sans';">
                Pilih dari gunung yang sedang buka — dengan informasi cuaca, status, dan komunitas terverifikasi.
            </p>
        </div>

        <div class="w-full h-[1px] bg-gray-300"></div>
    </section>

    <!-- GRID GUNUNG -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12 max-w-7xl mx-auto px-6 md:px-8">
        @foreach($gunungs as $item)
        <div class="relative rounded-3xl overflow-hidden shadow-lg group cursor-pointer mx-auto
                    w-full max-w-[405px] h-[480px] md:h-[563px]">

            <!-- FOTO -->
            <div class="w-full h-full bg-cover bg-center transition duration-500 group-hover:scale-105"
                style="background-image: url('{{ $item->foto ? asset("storage/" . $item->foto) : "https://via.placeholder.com/400x300" }}')">
            </div>

            <!-- GRADIENT -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>

            <!-- TEXT -->
            <div class="absolute bottom-0 w-full p-6 text-center text-white transition-all duration-500"
                 style="font-family: 'Zalando Sans';">

                <h3 class="text-3xl font-light mb-2 transition-all duration-500 translate-y-20 group-hover:-translate-y-0">
                    {{ $item->nama_gunung }}
                </h3>

                <p class="text-sm text-gray-200 opacity-0 transition-all duration-500 
                          translate-y-6 group-hover:opacity-100 group-hover:translate-y-0 line-clamp-3">
                    {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>

                <a href="{{ route('user.gunung.show', $item->id) }}"
                    class="inline-block mt-4 bg-white/20 backdrop-blur-md text-white px-6 py-2 rounded-full 
                           border border-white/40 hover:bg-white/30 transition opacity-0 duration-500
                           translate-y-6 group-hover:opacity-100 group-hover:translate-y-0">
                    Detail Gunung
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- BUTTON EKSPLORASI -->
    <div class="text-center mt-16">
        <a href="{{ route('user.gunung.explore') }}" 
           class="px-8 py-3 bg-black text-white rounded-full text-lg hover:bg-gray-800 transition">
            Eksplorasi Gunung Lainnya
        </a>
    </div>

    <!-- ARTIKEL SECTION -->
    <section id="artikel" class="max-w-7xl mx-auto px-6 md:px-8 py-20">

        <div class="flex flex-col md:flex-row justify-between items-start mb-16">
            <div>
                <p class="text-gray-600 text-lg mb-2" style="font-family: 'Zalando Sans';">Artikel</p>
                <h1 class="text-4xl md:text-5xl font-bold" style="font-family: 'Zalando Sans';">
                    Pelajari Lebih Dalam
                </h1>
            </div>

            <p class="max-w-md text-gray-600 text-lg mt-6 md:mt-0" style="font-family: 'Zalando Sans';">
                Konten berbasis riset, pengalaman nyata, dan data cuaca.
            </p>
        </div>

        <div class="w-full h-[1px] bg-gray-300 mb-10"></div>

        <!-- LIST ARTIKEL -->
        <div class="space-y-20">
            @foreach($artikels as $a)
            <a href="{{ route('user.artikel.show', $a->id) }}" class="block group">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10 items-center">

                    <!-- TEKS -->
                    <div>
                        <h3 class="text-2xl font-semibold mb-3 text-gray-900 group-hover:underline" style="font-family: 'Zalando Sans';">
                            {{ $a->judul }}
                        </h3>
                        <p class="leading-relaxed text-black" style="font-family: 'Zalando Sans';">
                            {{ $a->deskripsi_singkat }}
                        </p>
                    </div>

                    <!-- GAMBAR -->
                    <div>
                        <div class="rounded-3xl overflow-hidden shadow-lg">
                            <img src="{{ $a->gambar ? asset('storage/' . $a->gambar) : 'https://via.placeholder.com/600x400' }}"
                                 class="w-full h-[220px] md:h-[300px] object-cover opacity-90">
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <!-- BUTTON -->
        <div class="text-center mt-20">
            <a href="{{ route('user.artikel.index') }}"
               class="px-8 py-3 bg-black text-white rounded-full text-lg hover:bg-gray-800 transition">
                Lihat Artikel Lainnya
            </a>
        </div>
    </section>

    <!-- KOMUNITAS -->
    <section class="max-w-7xl mx-auto px-6 md:px-8 py-16 md:py-28">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

            <!-- LEFT -->
            <div class="flex flex-col gap-10">

                <!-- PLAYLIST CARD -->
                <div class="w-full max-w-[360px] bg-white rounded-[45px] shadow-[0_6px_25px_rgba(0,0,0,0.06)] 
                            px-6 py-4 flex items-center gap-4 border border-gray-100">
                    <img src="/storage/music/about.jpeg" class="w-14 h-14 rounded-[20px] object-cover">

                    <div class="flex-1 leading-tight">
                        <p class="text-[15px] font-semibold text-black">About You</p>
                        <p class="text-[13px] text-gray-500 mt-0.5">The 1975</p>
                    </div>

                    <!-- PLAY BUTTON -->
                    <button class="w-12 h-12 bg-white border border-gray-200 rounded-full 
                                flex items-center justify-center shadow-[0_2px_8px_rgba(0,0,0,0.1)]">
                        <div class="w-0 h-0 border-l-[10px] border-l-black border-y-[6px] border-y-transparent ml-[2px]"></div>
                    </button>
                </div>

                <!-- AVATAR STACK -->
                <div class="relative w-fit mt-4 ml-4">
                    <div class="flex -space-x-3">
                        <img src="/storage/avatar/fotodiri.jpg" class="w-12 h-12 rounded-full border-2 border-white shadow-md object-cover">
                        <img src="/storage/avatar/fotodiri.jpg" class="w-12 h-12 rounded-full border-2 border-white shadow-md object-cover">
                        <img src="/storage/avatar/fotodiri.jpg" class="w-12 h-12 rounded-full border-2 border-white shadow-md object-cover">
                        <img src="/storage/avatar/fotodiri.jpg" class="w-12 h-12 rounded-full border-2 border-white shadow-md object-cover">
                    </div>

                    <div class="absolute -top-10 left-40 bg-black text-white px-4 py-2 rounded-2xl shadow-md text-sm font-medium">
                        Hallo!
                    </div>

                    <div class="absolute -bottom-14 left-32 bg-white px-4 py-2 rounded-2xl shadow-md text-sm whitespace-nowrap">
                        Haii
                    </div>

                    <div class="absolute -right-8 top-4 bg-white shadow-md w-10 h-10 rounded-full flex items-center justify-center text-[14px] font-bold">
                        +2
                    </div>
                </div>
            </div>
            <!-- RIGHT -->
            <div class="pl-0 md:pl-6">
                <h2 class="text-4xl md:text-5xl font-semibold leading-tight mb-4" style="font-family: 'Zalando Sans';">
                    Ruang Percakapan<br>Sebelum Mendaki
                </h2>

                <p class="text-gray-600 mb-10 text-[17px] leading-relaxed max-w-md" style="font-family: 'Zalando Sans';">
                    Kamu bisa bertanya soal cuaca, cari teman dengan jadwal sama dan yang lainnya.
                </p>

                <div class="text-center md:text-left">
                    <a href="#" class="px-10 py-4 bg-black text-white rounded-full text-lg shadow-lg hover:bg-gray-900 transition inline-block">
                        Ikuti Komunitas
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- SLIDER -->
    <section class="py-24">
        <div class="overflow-hidden relative">
            <div class="flex gap-6 animate-marquee">

                @foreach($gunungs as $g)
                <div class="rounded-3xl overflow-hidden shadow-lg min-w-[320px] h-[420px]">
                    <img src="{{ $g->foto ? asset('storage/' . $g->foto) : 'https://via.placeholder.com/300' }}"
                        class="w-full h-full object-cover">
                </div>
                @endforeach

                @foreach($gunungs as $g)
                <div class="rounded-3xl overflow-hidden shadow-lg min-w-[320px] h-[420px]">
                    <img src="{{ $g->foto ? asset('storage/' . $g->foto) : 'https://via.placeholder.com/300' }}"
                        class="w-full h-full object-cover">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            animation: marquee 25s linear infinite;
        }
    </style>

    <h2 class="text-center text-3xl mt-12" style="font-family: 'Zalando Sans';">
        Mulai Petualanganmu Sekarang!
    </h2>

    <!-- FOOTER -->
    @include('components.footer')

</body>
</html>
