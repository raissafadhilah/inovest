<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Artikel;

class ArtikelUserController extends Controller
{
    public function index()
    {
        $artikel_utama = Artikel::latest()->first();

        $artikels = Artikel::where('id', '!=', $artikel_utama->id)
                            ->latest()
                            ->get(); 

        return view('user.artikel.index', compact('artikel_utama', 'artikels'));
    }





    public function show($id)
    {
        // Artikel yang sedang dibaca
        $artikel = Artikel::findOrFail($id);

        // Artikel lain untuk bagian "Lihat Artikel Lainnya"
        $artikels = Artikel::where('id', '!=', $id)
                    ->latest()
                    ->take(3)
                    ->get();

        return view('user.artikel.show', compact('artikel', 'artikels'));
    }
}
