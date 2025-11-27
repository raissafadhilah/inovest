@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-semibold mb-4">Edit Artikel</h2>

    <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Judul --}}
        <div class="mb-4">
            <label class="block font-medium">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $artikel->judul) }}" class="w-full border rounded p-2" required>
        </div>

        {{-- Deskripsi Singkat --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat" rows="3" class="w-full border px-3 py-2 rounded-md">{{ old('deskripsi_singkat', $artikel->deskripsi_singkat) }}</textarea>
            <p class="text-sm text-gray-500 mt-1">(Opsional — max 800 karakter)</p>
        </div>

        {{-- Deskripsi Penuh --}}
        <div class="mb-4">
            <label class="block font-medium">Deskripsi (Isi Lengkap)</label>
            <textarea name="deskripsi" rows="10" class="w-full border rounded p-2" required>{{ old('deskripsi', $artikel->deskripsi) }}</textarea>
        </div>

        {{-- Gambar --}}
        <div class="mb-4">
            <label class="block font-medium">Gambar Thumbnail</label>

            @if($artikel->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $artikel->gambar) }}" class="w-48 h-28 object-cover rounded">
                </div>
            @endif

            <input type="file" name="gambar" accept="image/*" class="w-full">
            <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
        </div>

        {{-- Action --}}
        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
            <a href="{{ route('admin.artikel.index') }}" class="px-4 py-2 border rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
