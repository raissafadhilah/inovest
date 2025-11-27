@extends('layouts.app')

@section('content')
<div class="max-w-[1100px] mx-auto px-4 md:px-8 py-10">

    {{-- BREADCRUMB --}}
    <div class="text-gray-700 text-[14px] mb-3 flex items-center gap-2" style="font-family: 'Inter', sans-serif;">
        <a href="{{ route('user.artikel.index') }}" class="hover:underline font-medium">Artikel</a>
        <span>/</span>
        <span class="text-black">{{ $artikel->judul }}</span>
    </div>

    {{-- TITLE --}}
    <h1 class="text-[36px] md:text-[44px] font-semibold tracking-tight text-black mb-4" style="font-family: 'Inter', sans-serif; line-height:1.15;">
        {{ $artikel->judul }}
    </h1>

    {{-- GAMBAR UTAMA --}}
    <div class="rounded-[26px] overflow-hidden mb-8 shadow-sm">
        <img src="{{ $artikel->gambar ? asset('storage/' . $artikel->gambar) : 'https://via.placeholder.com/1200x600' }}" class="w-full h-[350px] md:h-[430px] object-cover">
    </div>

    {{-- DESKRIPSI SINGKAT --}}
    @if($artikel->deskripsi_singkat)
    <div class="text-[16px] text-gray-800 leading-[1.25rem] mb-2" style="font-family: 'Inter', sans-serif; white-space: pre-line; margin:0;">
        {!! nl2br(e($artikel->deskripsi_singkat)) !!}
    </div>
    @endif

    {{-- DESKRIPSI / ISI LENGKAP (Compact, nomor rapat) --}}
    <div class="text-[16px] text-gray-800 leading-[1.25rem]" style="font-family: 'Zalando Sans', sans-serif; white-space: pre-line; margin:0;">
        @php
            // Pecah deskripsi berdasarkan nomor "1.", "2.", dst
            $pattern = '/(\d+\.\s*[^\n]+)/'; // nomor + judul sub-poin
            $lines = preg_split($pattern, $artikel->deskripsi, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        @endphp

        @foreach($lines as $index => $line)
            @if(preg_match('/^\d+\./', $line))
                <p class="font-semibold mb-0">{{ trim($line) }}</p>
            @else
                <p class="mb-2" style="margin:0;">{{ trim($line) }}</p>
            @endif
        @endforeach
    </div>
    <div class="w-full h-[1px] bg-gray-300 mb-10"></div>

    {{-- ARTIKEL LAINNYA (grid card) --}}
    <h2 class="text-[30px] md:text-[34px] font-semibold mt-8 mb-4" style="font-family: 'Inter', sans-serif;">
        Artikel Lainnya
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($artikels as $a)
        <a href="{{ route('user.artikel.show', $a->id) }}" class="block group">
            <div class="w-full rounded-[18px] overflow-hidden mb-2 border border-gray-200 shadow-sm">
                <img src="{{ $a->gambar ? asset('storage/' . $a->gambar) : 'https://via.placeholder.com/328x180' }}" class="w-[328px] h-[180px] object-cover mx-auto rounded-[18px] group-hover:scale-[1.05] transition duration-300">
            </div>

            <h3 class="text-[17px] font-semibold text-black mb-1 leading-tight group-hover:underline" style="font-family: 'Inter', sans-serif; margin:0;">
                {{ $a->judul }}
            </h3>

            <p class="text-[14px] text-gray-600 leading-[1.25rem]" style="font-family: 'Inter', sans-serif; margin:0;">
                {{ Str::limit(strip_tags($a->deskripsi_singkat ?? $a->deskripsi), 120) }}
            </p>
        </a>
        @endforeach
    </div>

    <div class="h-16"></div>
</div>
@endsection
