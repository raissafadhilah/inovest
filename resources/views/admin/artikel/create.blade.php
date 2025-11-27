@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-semibold mb-4">Buat Artikel Baru</h2>

    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Judul --}}
        <div class="mb-4">
            <label class="block font-medium">Judul</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="w-full border rounded p-2" required>
        </div>

        {{-- Deskripsi Singkat --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Deskripsi Singkat (Opsional — max 800 karakter)</label>
            <textarea name="deskripsi_singkat" rows="3" class="w-full border px-3 py-2 rounded-md">{{ old('deskripsi_singkat') }}</textarea>
        </div>

        {{-- Deskripsi Full --}}
        <div class="mb-4">
            <label class="block font-medium">Deskripsi (Isi Lengkap)</label>
            <textarea name="deskripsi" rows="10" class="w-full border rounded p-2" required>{{ old('deskripsi') }}</textarea>
            <p class="text-sm text-gray-500 mt-1">Boleh pakai editor atau HTML.</p>
        </div>

        {{-- Input Gambar --}}
        <div class="mb-4">
            <label class="block font-medium">Gambar Thumbnail</label>
            <input type="file" name="gambar" accept="image/*" class="w-full">
        </div>

        {{-- Submit --}}
        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
            <a href="{{ route('admin.artikel.index') }}" class="px-4 py-2 border rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
