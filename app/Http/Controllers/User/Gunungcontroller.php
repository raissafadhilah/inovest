<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use App\Models\Artikel;
use Illuminate\Support\Facades\Http;

class GunungController extends Controller
{
    public function index()
    {
        $gunungs = Gunung::where('is_popular', true)->get();
        $artikel_utama = Artikel::orderBy('created_at', 'asc')->first();
        $artikels = Artikel::where('id', '!=', $artikel_utama->id)
                            ->orderBy('created_at', 'asc')
                            ->take(2)
                            ->get();

        return view('user.gunung.index', compact('gunungs', 'artikels'));
    }

    public function explore()
    {
        $gunungs = Gunung::all();
        return view('user.gunung.explore', compact('gunungs'));
    }

    public function show(Gunung $gunung)
    {
        $cuaca = '-';
        $suhu  = '-';
        $icon  = 'default.png'; 

        $lainnya = Gunung::where('id', '!=', $gunung->id)
                          ->inRandomOrder()
                          ->take(3)
                          ->get();

        if ($gunung->latitude && $gunung->longitude) {
            $apiKey = env('OPENWEATHER_API_KEY');

            try {
                $res = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                    'lat' => $gunung->latitude,
                    'lon' => $gunung->longitude,
                    'appid' => $apiKey,
                    'units' => 'metric',
                    'lang' => 'id',
                ]);

                if ($res->ok()) {
                    $data  = $res->json();
                    $cuaca = strtolower($data['weather'][0]['description'] ?? '-');
                    $suhu  = $data['main']['temp'] ?? '-';
                }
            } catch (\Exception $e) {
                // ignore error
            }
        }
        $icon = match(true) {
        str_contains($cuaca, 'badai') 
            || str_contains($cuaca, 'petir') 
            || str_contains($cuaca, 'thunder')
            => 'badai.png',
        str_contains($cuaca, 'hujan') 
            || str_contains($cuaca, 'rain')
            => 'hujan.png',
        str_contains($cuaca, 'mendung')
            || str_contains($cuaca, 'gloom')
            => 'mendung.png',
        str_contains($cuaca, 'kabut') 
            || str_contains($cuaca, 'fog') 
            || str_contains($cuaca, 'mist')
            => 'kabut.png',
        (str_contains($cuaca, 'awan') 
            || str_contains($cuaca, 'cloud'))
            => 'berawan.png',
        str_contains($cuaca, 'cerah') 
            || str_contains($cuaca, 'clear')
            => 'cerah.png',
        default => 'default.png',
    };

        return view('user.gunung.show', compact('gunung', 'cuaca', 'suhu', 'lainnya', 'icon'));
    }
}
