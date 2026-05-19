<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Routing\Controller;

class LayananController extends Controller
{
    public function index() {
        $layanans = Layanan::all();
        return view('layanan.index', compact('layanans')); // 'home' sesuaikan dengan nama file homepage Anda
    }

}