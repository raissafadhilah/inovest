<!DOCTYPE html>
<html>
<head>
    <title>Tambah Gunung</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 25px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"],
        textarea {
            width: 100%;
            max-width: 600px;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        input[type="file"] {
            margin-top: 5px;
        }
        .button-group {
            margin-top: 25px;
        }
        .button-group button {
            padding: 10px 20px;
            font-size: 16px;
            margin-right: 10px;
            cursor: pointer;
        }
        .preview-img {
            margin-top: 5px;
            width: 150px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<h2>Tambah Gunung</h2>

{{-- ERROR VALIDATION --}}
@if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.gunung.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- NAMA --}}
    <label>Nama Gunung:</label>
    <input type="text" name="nama_gunung" value="{{ old('nama_gunung') }}" required>

    {{-- DESKRIPSI --}}
    <label>Deskripsi:</label>
    <textarea name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>

    {{-- TIPS --}}
    <label>Tips Pendakian:</label>
    <textarea name="tips" rows="3" required>{{ old('tips') }}</textarea>

    {{-- ESTIMASI --}}
    <label>Estimasi Waktu Pendakian:</label>
    <input type="text" name="estimasi_pendakian" value="{{ old('estimasi_pendakian') }}" required>

    {{-- KOORDINAT --}}
    <label>Latitude:</label>
    <input type="text" name="latitude" value="{{ old('latitude') }}">

    <label>Longitude:</label>
    <input type="text" name="longitude" value="{{ old('longitude') }}">

    {{-- FOTO UTAMA --}}
    <label>Foto Gunung (utama):</label>
    <input type="file" name="foto">

    {{-- FOTO DETAIL (untuk halaman show) --}}
    <label>Foto Detail (untuk halaman detail gunung):</label>
    <input type="file" name="foto_detail">

    {{-- FOTO VIEW GALERI 1–5 --}}
    <label>Foto View 1:</label>
    <input type="file" name="foto_view1">

    <label>Foto View 2:</label>
    <input type="file" name="foto_view2">

    <label>Foto View 3:</label>
    <input type="file" name="foto_view3">

    <label>Foto View 4:</label>
    <input type="file" name="foto_view4">

    <label>Foto View 5:</label>
    <input type="file" name="foto_view5">

    {{-- POPULER --}}
    <label style="display:flex; align-items:center; gap:6px; margin-top:15px;">
        <input type="checkbox" name="is_popular" value="1">
        Tandai sebagai Gunung Populer
    </label>

    {{-- BUTTON --}}
    <div class="button-group">
        <button type="submit">Simpan</button>
        <a href="{{ route('admin.gunung.index') }}">
            <button type="button">Kembali</button>
        </a>
    </div>

</form>

</body>
</html>
