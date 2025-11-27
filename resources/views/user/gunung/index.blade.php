<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Altura</title>
    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=TikTok+Sans:opsz,wght@12..36,300..900&family=Zalando+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="bg-alturaGray text-gray-900">

    <!-- NAVBAR -->
    <header id="navbar" class="fixed inset-x-0 top-0 z-50 bg-transparent transition-all duration-300">
        <div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2">
                <img src="/storage/logo/altura-logomark.png" alt="Logo Altura" class="w-8 h-8 object-contain" style="mix-blend-mode: difference;">
                <span id="logo-text" class="text-white text-2xl font-medium" style="mix-blend-mode: difference;">Altura</span>
            </a>
            <nav class="hidden md:flex items-center gap-10">
                <a href="#gunung" class="text-white hover:opacity-80">Gunung</a>
                <a href="#artikel" class="text-white hover:opacity-80">Artikel</a>
                <a href="#" class="text-white hover:opacity-80">Komunitas</a>
            </nav>
            <a href="#" class="hidden md:block bg-white/20 text-white px-8 py-4 rounded-full backdrop-blur-md hover:bg-white/30 transition">
                Ikuti Komunitas
            </a>
        </div>
    </header>

    <!-- NAVBAR SCROLL SCRIPT -->
    <script>
        document.addEventListener("scroll", () => {
            const nav = document.getElementById("navbar");
            if (window.scrollY > 80) {
                nav.classList.add("bg-white/90", "backdrop-blur-md", "shadow-md");
                nav.querySelectorAll("a").forEach(a => {
                    a.classList.remove("text-white");
                    a.classList.add("text-gray-900");
                });
            } else {
                nav.classList.remove("bg-white/90", "backdrop-blur-md", "shadow-md");
                nav.classList.add("bg-transparent");
                nav.querySelectorAll("a").forEach(a => {
                    a.classList.remove("text-gray-900");
                    a.classList.add("text-white");
                });
            }
        });
    </script>

    <!-- HERO SECTION -->
    <section class="relative h-[100vh] bg-cover bg-center overflow-hidden" style="background-image: url('/storage/image2.jpg');">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-transparent"></div>
        <div class="relative z-10 flex flex-col justify-center items-center text-center h-full px-6">
            <h1 class="text-5xl md:text-7xl font-medium text-white leading-tight">
                Ayo Eksplorasi<br>Gunung Bersama!
            </h1>
            <p class="text-white/90 text-[16px] mt-6 max-w-1xl">
                Dapatkan informasi real-time tentang cuaca, jalur, dan status pendakian gunung favoritmu.
            </p>
            <!-- POPULER -->
            <div class="flex flex-wrap justify-center gap-6 mt-4 text-white text-lg md:text-xl font-medium">
                <span class="opacity-90">Populer :</span>
                <a href="{{ route('user.gunung.show', 17) }}" class="relative pb-1 hover:opacity-80"> Gn. Rinjani 
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>
                <a href="{{ route('user.gunung.show', 18) }}" class="relative pb-1 hover:opacity-80"> Gn. Gede
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>
                <a href="{{ route('user.gunung.show', 19) }}" class="relative pb-1 hover:opacity-80"> Gn. Prau
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>
                <a href="{{ route('user.gunung.show', 20) }}" class="relative pb-1 hover:opacity-80"> Gn. Papandayan
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION TEMUKAN GUNUNGMU -->
    <section id="gunung" class="max-w-7xl mx-auto px-8 py-8">
        <div class="flex flex-col-reverse md:flex-row justify-between items-start mb-12 md:items-center">
            <div class="mb-4 md:mb-0">
                <p class="text-gray-600 text-lg mb-2" style="font-family: 'Zalando Sans', sans-serif; letter-spacing:-1px">Gunung</p>
                <h1 class="text-6xl font-light" style="font-family: 'Zalando Sans', sans-serif; letter-spacing:-4px">Temukan Gunungmu</h1>
            </div>
            <p class="max-w-md text-gray-600 text-lg md:ml-10 mt-2" style="font-family: 'Zalando Sans', sans-serif; letter-spacing:-0.5px">
                Pilih dari gunung yang sedang buka — dengan informasi cuaca, status, dan komunitas terverifikasi.
            </p>
        </div>
       <div class="w-full h-[1px] bg-gray-300"></div>
    </section>
    <!-- GRID GUNUNG -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 justify-center max-w-7xl mx-auto px-8">
        @foreach($gunungs as $item)

        <div class="relative rounded-3xl overflow-hidden shadow-lg group cursor-pointer mx-auto"
            style="width: 405.36px; height: 563px;">

            <!-- FOTO -->
            <div class="w-full h-full bg-cover bg-center transition duration-500 group-hover:scale-105"
                style="background-image: url('{{ $item->foto ? asset("storage/" . $item->foto) : "https://via.placeholder.com/400x300" }}')">
            </div>

            <!-- GRADIENT -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>

            <!-- TEXT WRAPPER -->
            <div class="absolute bottom-0 w-full p-6 text-center text-white transition-all duration-500"
                style="font-family: 'Zalando Sans', sans-serif;">

                <!-- NAMA GUNUNG -->
                <h3 class="text-3xl font-light mb-2 transition-all duration-500
                        translate-y-20 group-hover:-translate-y-0">
                    {{ $item->nama_gunung }}
                </h3>

                <!-- DESKRIPSI -->
                <p class="text-sm text-gray-200 line-clamp-3 opacity-0 
                        transition-all duration-500
                        translate-y-6 group-hover:translate-y-0 
                        group-hover:opacity-100">
                    {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>

                <!-- BUTTON -->
                <a href="{{ route('user.gunung.show', $item->id) }}"
                class="inline-block mt-4 bg-white/20 backdrop-blur-md text-white px-6 py-2 rounded-full 
                        border border-white/40 hover:bg-white/30 transition 
                        opacity-0 group-hover:opacity-100
                        translate-y-6 group-hover:translate-y-0 duration-500">
                    Detail Gunung
                </a>

            </div>

        </div>

        @endforeach
    </div>


    <!-- BUTTON EKSPLORASI -->
    <div class="text-center mt-16">
        <a href="{{ route('user.gunung.explore') }}" class="px-8 py-3 bg-black text-white rounded-full text-lg hover:bg-gray-800 transition">
            Eksplorasi Gunung Lainnya
        </a>
    </div>

    <!-- SECTION ARTIKEL -->
    <section id="artikel" class="max-w-7xl mx-auto px-8 py-20">
        <!-- HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-start mb-16">
            <div>
                <p class="text-gray-600 text-lg mb-2" style="font-family: 'Zalando Sans', sans-serif;">Artikel</p>
                <h1 class="text-4xl font-bold" style="font-family: 'Zalando Sans', sans-serif;">Pelajari Lebih Dalam</h1>
            </div>
            <p class="max-w-md text-gray-600 text-lg mt-6 md:mt-2" style="font-family: 'Zalando Sans', sans-serif;">
                Konten berbasis riset, pengalaman nyata, dan data cuaca.
            </p>
        </div>

        <div class="w-full h-[1px] bg-gray-300 mb-10"></div>

        <!-- LIST ARTIKEL -->
        <div class="space-y-20">
            @foreach($artikels as $a)
            <a href="{{ route('user.artikel.show', $a->id) }}" class="block group">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3 group-hover:underline"
                            style="font-family: 'Zalando Sans', sans-serif;">
                            {{ $a->judul }}
                        </h3>
                        <p class="leading-relaxed text-black"
                                style="font-family: 'Zalando Sans', sans-serif;">
                                {{ $a->deskripsi_singkat }}
                        </p>

                    </div>

                    <div>
                        <div class="rounded-3xl overflow-hidden shadow-lg">
                            <img src="{{ $a->gambar ? asset('storage/' . $a->gambar) : 'https://via.placeholder.com/600x400' }}"
                                 class="w-full h-[250px] md:h-[300px] object-cover opacity-90">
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

    <!-- FOOTER -->
    @include('components.footer')

</body>
</html>
