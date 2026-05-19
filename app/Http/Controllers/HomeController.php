<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Video;
use App\Models\Galeri;
use App\Models\Penduduk;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    // HALAMAN HOME
    public function index()
    {
        $videos = Video::all();

        $galeris = Galeri::all();

        $data = Penduduk::latest()->first();

        $beritas = Berita::all();


        return view('welcome', compact(

            'videos',
            'galeris',
            'data',
            'beritas',
            

        ));
    }
}

    // HALAMAN PROFIL
    