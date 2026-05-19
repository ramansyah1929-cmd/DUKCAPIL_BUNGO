<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Routing\Route;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    //
    // USER
    //

    public function index()
    {
        $beritas = Berita::latest()->get();

        return view('berita.index', compact('beritas'));
    }

    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();

        return view('berita.detail', compact('berita'));
    }

    //
    // ADMIN
    //

    public function adminIndex()
    {
        $beritas = Berita::latest()->get();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = time().'.'.$request->gambar->extension();

            $request->gambar->move(public_path('berita-kami'), $gambar);
        }

        Berita::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'isi' => $request->isi,
            'gambar' => $gambar,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('admin.berita.index');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);

        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $gambar = $berita->gambar;

        if ($request->hasFile('gambar')) {

            $gambar = time().'.'.$request->gambar->extension();

            $request->gambar->move(public_path('berita-kami'), $gambar);
        }

        $berita->update([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'isi' => $request->isi,
            'gambar' => $gambar,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('admin.berita.index');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        $berita->delete();

        return back();
    }
    
}

