@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-8 py-16">

    {{-- BREADCRUMB --}}
    <div class="text-gray-600 text-sm mb-6" style="font-family: 'Zalando Sans', sans-serif;">
        <a href="{{ route('user.gunung.index') }}" class="hover:underline">Gunung</a>
        <span class="mx-2">></span>
        <span class="text-black">{{ $gunung->nama_gunung }}</span>
    </div>

    {{-- JUDUL --}}
    <h1 class="text-4xl md:text-5xl font-semibold mb-10"
        style="font-family: 'Zalando Sans', sans-serif;">
        {{ $gunung->nama_gunung }}
    </h1>

    {{-- FOTO UTAMA --}}
    <div class="rounded-3xl overflow-hidden shadow-lg mb-14">
        @if($gunung->foto_detail)
            <img src="{{ asset('storage/'.$gunung->foto_detail) }}" class="w-full h-[420px] object-cover">
        @elseif($gunung->foto)
            <img src="{{ asset('storage/'.$gunung->foto) }}" class="w-full h-[420px] object-cover">
        @else
            <img src="https://via.placeholder.com/1200x500" class="w-full h-[420px] object-cover">
        @endif
    </div>

    {{-- GRID INFO --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

        {{-- LEFT SIDE --}}
        <div>
            {{-- Deskripsi --}}
            <h2 class="text-xl font-semibold mb-3" style="font-family: 'Zalando Sans', sans-serif;">
                Deskripsi Gunung
            </h2>
            <p class="text-gray-700 leading-relaxed mb-10"
               style="font-family: 'Zalando Sans', sans-serif;">
               {{ $gunung->deskripsi ?? '-' }}
            </p>

            {{-- Latitude --}}
            <h2 class="text-xl font-semibold mb-3" style="font-family: 'Zalando Sans', sans-serif;">
                Latitude & Longitude
            </h2>
            <p class="text-gray-800" style="font-family: 'Zalando Sans', sans-serif;">
                Latitude: {{ $gunung->latitude ?? '-' }}
            </p>
            <p class="text-gray-800 mt-1" style="font-family: 'Zalando Sans', sans-serif;">
                Longitude: {{ $gunung->longitude ?? '-' }}
            </p>
        </div>

        {{-- RIGHT SIDE --}}
        <div>
            {{-- Cuaca --}}
            <h2 class="text-xl font-semibold mb-3" style="font-family: 'Zalando Sans', sans-serif;">
                Cuaca
            </h2>
            <div class="flex items-center gap-5 mb-10">

                <img src="{{ asset('weather-icons/' . $icon) }}"
                    class="w-24 h-24 object-contain">

                <div>
                    <p class="text-gray-800 font-medium text-lg"
                    style="font-family: 'Zalando Sans', sans-serif;">
                        {{ ucfirst($cuaca) ?? '-' }}
                    </p>
                    <p class="text-gray-600"
                    style="font-family: 'Zalando Sans', sans-serif;">
                        {{ $suhu ?? '-' }} °C
                    </p>
                </div>
            </div>


            {{-- Estimasi Pendakian --}}
            <h2 class="text-xl font-semibold mb-3" style="font-family: 'Zalando Sans', sans-serif;">
                Estimasi Pendakian
            </h2>
            <p class="text-gray-800"
               style="font-family: 'Zalando Sans', sans-serif;">
                {{ $gunung->estimasi_pendakian ?? '-' }}
            </p>
        </div>
    </div>

    {{-- GARIS PEMBATAS --}}
    <div class="w-full h-[1px] bg-gray-300 my-16"></div>

    {{-- GUNUNG LAINNYA --}}
    <h2 class="text-3xl font-semibold mb-8"
        style="font-family: 'Zalando Sans', sans-serif;">
        Gunung Lainnya
    </h2>

    <div class="w-full px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 justify-center max-w-7xl mx-auto">

            @foreach($lainnya as $item)
            <div class="relative rounded-3xl overflow-hidden shadow-lg group cursor-pointer mx-auto
                w-[350px] h-[480px] md:w-[360px] md:h-[500px]">

                <!-- FOTO -->
                <div class="w-full h-full bg-cover bg-center transition duration-500 group-hover:scale-105"
                    style="background-image: url('{{ $item->foto ? asset("storage/" . $item->foto) : "https://via.placeholder.com/400x300" }}')">
                </div>

                <!-- GRADIENT -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>

                <!-- TEXT -->
                <div class="absolute bottom-0 w-full p-6 text-center text-white transition-all duration-500"
                    style="font-family: 'Zalando Sans', sans-serif;">

                    <h3 class="text-3xl font-light mb-2 transition-all duration-500
                            translate-y-20 group-hover:-translate-y-0">
                        {{ $item->nama_gunung }}
                    </h3>

                    <p class="text-sm text-gray-200 line-clamp-3 opacity-0 
                            transition-all duration-500
                            translate-y-6 group-hover:translate-y-0 
                            group-hover:opacity-100">
                        {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                    </p>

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
    </div>



</div>
@endsection
