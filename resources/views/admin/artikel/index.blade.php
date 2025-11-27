@extends('layouts.admin')

@section('content')

<h2 class="text-lg font-bold mb-4">Daftar Artikel</h2>

<a href="{{ route('admin.artikel.create') }}" class="px-3 py-2 bg-blue-500 text-white rounded">Tambah Artikel</a>

<table border="1" cellpadding="8" class="mt-4 w-full text-sm">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

    @foreach($artikels as $a)
    <tr>
        <td>{{ $a->id }}</td>
        <td>{{ $a->judul }}</td>
        <td>{{ Str::limit($a->deskripsi, 80) }}</td>
        <td>
            @if($a->gambar)
                <img src="{{ asset('storage/'.$a->gambar) }}" width="90">
            @endif
        </td>
        <td class="flex gap-2">
            <a href="{{ route('admin.artikel.edit', $a->id) }}" class="text-blue-600">Edit</a>

            <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="text-red-600" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
