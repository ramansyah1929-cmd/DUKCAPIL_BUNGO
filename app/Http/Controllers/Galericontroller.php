<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GaleriController extends Controller
{
    // TABEL
    public function index()
    {
        $galeris = Galeri::latest()->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.galeri.create');
    }

    // SIMPAN
    public function store(Request $request)
    {
        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = time().'.'.$request->foto->extension();

            $request->foto->move(public_path('galeri'), $foto);
        }

        Galeri::create([

            'judul' => $request->judul,

            'foto' => $foto

        ]);

        return redirect()->route('galeri.index');
    }

    // EDIT
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $foto = $galeri->foto;

        if ($request->hasFile('foto')) {

            $foto = time().'.'.$request->foto->extension();

            $request->foto->move(public_path('galeri'), $foto);
        }

        $galeri->update([

            'judul' => $request->judul,

            'foto' => $foto

        ]);

        return redirect()->route('galeri.index');
    }

    // HAPUS
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        if (file_exists(public_path('galeri/'.$galeri->foto))) {

            unlink(public_path('galeri/'.$galeri->foto));
        }

        $galeri->delete();

        return redirect()->route('galeri.index');
    }
}