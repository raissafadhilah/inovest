<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class GunungController extends Controller
{
    public function index()
    {
        $gunungs = Gunung::orderBy('created_at', 'desc')->get();
        return view('admin.gunung.index', compact('gunungs'));
    }

    public function create()
    {
        return view('admin.gunung.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gunung' => 'required',
            'deskripsi' => 'required',
            'tips' => 'required',
            'estimasi_pendakian' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|image',
            'foto_detail' => 'nullable|image',
            'foto_view1' => 'nullable|image',
            'foto_view2' => 'nullable|image',
            'foto_view3' => 'nullable|image',
            'foto_view4' => 'nullable|image',
            'foto_view5' => 'nullable|image',
            'is_popular' => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('gunung', 'public');
        }

        if ($request->hasFile('foto_detail')) {
            $validated['foto_detail'] = $request->file('foto_detail')->store('gunung/detail', 'public');
        }

        foreach (range(1,5) as $i) {
            $field = "foto_view$i";
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('gunung/view', 'public');
            }
        }

        $validated['is_popular'] = $request->has('is_popular');

        Gunung::create($validated);

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil ditambahkan!');
    }

    public function edit(Gunung $gunung)
    {
        return view('admin.gunung.edit', compact('gunung'));
    }

    public function update(Request $request, Gunung $gunung)
    {
        $validated = $request->validate([
            'nama_gunung' => 'required',
            'deskripsi' => 'required',
            'tips' => 'required',
            'estimasi_pendakian' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|image',
            'foto_detail' => 'nullable|image',
            'foto_view1' => 'nullable|image',
            'foto_view2' => 'nullable|image',
            'foto_view3' => 'nullable|image',
            'foto_view4' => 'nullable|image',
            'foto_view5' => 'nullable|image',
            'is_popular' => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($gunung->foto && Storage::disk('public')->exists($gunung->foto)) {
                Storage::disk('public')->delete($gunung->foto);
            }
            $validated['foto'] = $request->file('foto')->store('gunung', 'public');
        }

        if ($request->hasFile('foto_detail')) {
            if ($gunung->foto_detail && Storage::disk('public')->exists($gunung->foto_detail)) {
                Storage::disk('public')->delete($gunung->foto_detail);
            }
            $validated['foto_detail'] = $request->file('foto_detail')->store('gunung/detail', 'public');
        }

        foreach (range(1,5) as $i) {
            $field = "foto_view$i";
            if ($request->hasFile($field)) {
                if ($gunung->$field && Storage::disk('public')->exists($gunung->$field)) {
                    Storage::disk('public')->delete($gunung->$field);
                }
                $validated[$field] = $request->file($field)->store('gunung/view', 'public');
            }
        }

        $validated['is_popular'] = $request->has('is_popular');

        $gunung->update($validated);

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil diperbarui!');
    }

    public function destroy(Gunung $gunung)
    {
        $fields = ['foto', 'foto_detail', 'foto_view1', 'foto_view2', 'foto_view3', 'foto_view4', 'foto_view5'];

        foreach ($fields as $field) {
            if ($gunung->$field && Storage::disk('public')->exists($gunung->$field)) {
                Storage::disk('public')->delete($gunung->$field);
            }
        }

        $gunung->delete();

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil dihapus.');
    }

    // =================================================
    // Fungsi ambil cuaca
    // =================================================
    public function weather(Gunung $gunung)
    {
        if (!$gunung->latitude || !$gunung->longitude) {
            return response()->json(['error' => 'Belum ada koordinat']);
        }

        $apiKey = env('OPENWEATHER_API_KEY');
        if (!$apiKey) return response()->json(['error' => 'API key belum diatur']);

        try {
            $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
                'lat' => $gunung->latitude,
                'lon' => $gunung->longitude,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'id'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'temp' => $data['main']['temp'] ?? '-',
                    'humidity' => $data['main']['humidity'] ?? '-',
                    'description' => $data['weather'][0]['description'] ?? '-',
                    'icon' => $data['weather'][0]['icon'] ?? '-',
                    'wind' => $data['wind']['speed'] ?? '-',
                ]);
            }

            return response()->json(['error' => 'Gagal ambil data cuaca']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal koneksi']);
        }
    }
}
