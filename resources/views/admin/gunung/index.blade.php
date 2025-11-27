@extends('layouts.admin')

@section('content')

<h2 class="text-lg font-bold mb-4">Daftar Gunung</h2>

{{-- Tombol Aksi --}}
<div class="flex gap-3 mb-4">
    <a href="{{ route('admin.gunung.create') }}" 
       class="px-3 py-2 bg-blue-500 text-white rounded">Tambah Gunung</a>

    <a href="/admin/artikel" 
       class="px-3 py-2 bg-blue-500 text-white rounded">Kelola Artikel</a>
</div>

{{-- Notifikasi --}}
@if(session('success'))
    <p class="text-green-600 mb-3">{{ session('success') }}</p>
@endif

{{-- Table --}}
<table class="w-full text-sm bg-white shadow border">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2 border">No</th>
            <th class="p-2 border">Nama</th>
            <th class="p-2 border">Foto</th>
            <th class="p-2 border">Deskripsi</th>
            <th class="p-2 border">Tips</th>
            <th class="p-2 border">Estimasi</th>
            <th class="p-2 border">Latitude</th>
            <th class="p-2 border">Longitude</th>
            <th class="p-2 border">Cuaca</th>
            <th class="p-2 border">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($gunungs as $gunung)
            <tr class="border">
                <td class="p-2 border">{{ $loop->iteration }}</td>
                <td class="p-2 border">{{ $gunung->nama_gunung }}</td>

                <td class="p-2 border">
                    @if($gunung->foto)
                        <img src="{{ asset('storage/'.$gunung->foto) }}" 
                             class="w-20 h-14 object-cover rounded">
                    @else
                        <span class="text-gray-500">Tidak ada foto</span>
                    @endif
                </td>

                <td class="p-2 border">{{ Str::limit($gunung->deskripsi, 50) }}</td>
                <td class="p-2 border">{{ Str::limit($gunung->tips, 50) }}</td>
                <td class="p-2 border">{{ $gunung->estimasi_pendakian ?? '-' }}</td>
                <td class="p-2 border">{{ $gunung->latitude ?? '-' }}</td>
                <td class="p-2 border">{{ $gunung->longitude ?? '-' }}</td>

                <td class="p-2 border" id="cuaca-{{ $gunung->id }}">
                    <span class="text-gray-500">Memuat...</span>
                </td>

                <td class="p-2 border flex gap-2">
                    <a href="{{ route('admin.gunung.edit', $gunung->id) }}" 
                       class="text-blue-600">Edit</a>

                    <form action="{{ route('admin.gunung.destroy', $gunung->id) }}" 
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600"
                                onclick="return confirm('Yakin mau hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center p-3 text-gray-500">
                    Belum ada data gunung.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Script Cuaca --}}
<script>
    const gunungs = @json($gunungs);

    function renderWeatherCell(id, data) {
        const el = document.getElementById('cuaca-' + id);
        if (!el) return;

        if (data.error) {
            el.innerHTML = `<span class="text-red-600">${data.error}</span>`;
            return;
        }

        el.innerHTML = `
            <div>
                <b>${data.description ?? '-'}</b><br>
                🌡 ${data.temp ?? '-'}°C<br>
                💧 ${data.humidity ?? '-'}%<br>
                💨 ${data.wind ?? '-'} m/s
            </div>
        `;
    }

    gunungs.forEach(g => {
        if (g.latitude && g.longitude) {
            fetch(`/admin/gunung/${g.id}/weather`)
                .then(res => res.json())
                .then(json => renderWeatherCell(g.id, json))
                .catch(() => renderWeatherCell(g.id, { error: 'Gagal koneksi' }));
        } else {
            document.getElementById('cuaca-' + g.id).innerHTML =
                `<span class="text-gray-400">(Belum ada koordinat)</span>`;
        }
    });
</script>

@endsection
