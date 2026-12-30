<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Service;
use App\Models\Profil;

class BerandaController extends Controller
{
    public function index()
    {
        // Artikel terbaru
        $artikels = Artikel::latest()->take(5)->get();

        // Galeri
        $galeris = Galeri::latest()->get();

        // Layanan / Produk
        $services = Service::latest()->get();

        // Profil Perusahaan
        $profil = Profil::first();

        return view('home', compact(
            'artikels',
            'galeris',
            'services',
            'profil'
        ));
    }
}