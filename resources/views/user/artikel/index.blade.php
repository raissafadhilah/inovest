<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Altura</title>

    <link href="https://fonts.googleapis.com/css2?family=Zalando+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="bg-white">

<div class="max-w-7xl mx-auto px-5 py-10">

    <!-- BREADCRUMB -->
    <div class="text-gray-600 text-sm mb-6" style="font-family: 'Zalando Sans', sans-serif;">
        <a href="/" class="hover:underline">Artikel</a>
        <span class="mx-2">›</span>
        <span class="text-black">Lihat Artikel Lainnya</span>
    </div>

    <!-- TITLE -->
    <h1 class="text-4xl md:text-5xl font-bold mb-14 text-black"
        style="font-family: 'Zalando Sans', sans-serif;">
        Pelajari Lebih Dalam
    </h1>

    @if($artikels->count() > 0)

    <!-- GRID ARTIKEL -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-x-12 gap-y-16">

        @foreach($artikels as $artikel)
        <a href="{{ route('user.artikel.show', $artikel->id) }}" class="block group">

            <!-- IMAGE -->
            <div class="rounded-3xl overflow-hidden shadow-md mb-4">
                <img src="{{ $artikel->gambar ? asset('storage/' . $artikel->gambar) : 'https://via.placeholder.com/600x400' }}"
                     class="w-full h-[220px] object-cover">
            </div>

            <!-- TITLE -->
            <h3 class="text-xl font-semibold text-black mb-2 group-hover:underline"
                style="font-family: 'Zalando Sans', sans-serif;">
                {{ $artikel->judul }}
            </h3>

            <!-- DESCRIPTION -->
            <p class="text-gray-700 text-[15px] leading-relaxed"
               style="font-family: 'Zalando Sans', sans-serif;">
                {{ $artikel->deskripsi_singkat 
                    ? strip_tags($artikel->deskripsi_singkat)
                    : Str::limit(strip_tags($artikel->deskripsi), 150)
                }}
            </p>

        </a>
        @endforeach

    </div>

    @else
        <p class="text-gray-500 text-center text-lg">
            Belum ada artikel tersedia.
        </p>
    @endif

</div>

@include('components.footer')
</body>
</html>
