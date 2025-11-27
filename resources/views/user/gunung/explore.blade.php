@extends('layouts.app')

@section('content')

<div class="pt-10"></div>

<!-- BREADCRUMB -->
<nav class="max-w-7xl mx-auto px-8 flex items-center gap-2 text-gray-500 text-sm mb-6"
     style="font-family: 'Zalando Sans', sans-serif;">
    
    <a href="/#gunung" class="hover:text-gray-700">Gunung</a>
    <span class="text-gray-400">></span>
    <span class="text-black font-medium">Eksplorasi Gunung Lainnya</span>

</nav>

<!-- TITLE -->
<section class="max-w-7xl mx-auto px-8" style="font-family: 'Zalando Sans', sans-serif;">
    <h1 class="text-4xl font-bold">Temukan Gunungmu</h1>
</section>

<!-- GRID LIST -->
<section class="max-w-7xl mx-auto px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

        @foreach($gunungs as $item)

        <div class="relative rounded-3xl overflow-hidden shadow-lg group cursor-pointer">

            <!-- FOTO -->
            <div class="h-[500px] bg-cover bg-center transition duration-300 group-hover:scale-105"
                 style="background-image: url('{{ $item->foto ? asset("storage/" . $item->foto) : "https://via.placeholder.com/500" }}')">
            </div>

            <!-- GRADIENT -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>

            <!-- TEXT -->
            <div class="absolute bottom-0 p-6 text-white" style="font-family: 'Zalando Sans', sans-serif;">

                <h3 class="text-2xl font-semibold mb-2">{{ $item->nama_gunung }}</h3>

                <p class="text-sm text-gray-200 line-clamp-3">
                    {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>

                <a href="{{ route('user.gunung.show', $item->id) }}"
                   class="inline-block mt-4 bg-white/20 backdrop-blur-md text-white px-6 py-2 rounded-full border border-white/40 hover:bg-white/30 transition">
                    Detail Gunung
                </a>

            </div>

        </div>

        @endforeach

    </div>
</section>

@endsection
