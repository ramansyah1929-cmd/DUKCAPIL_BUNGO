<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use Illuminate\Routing\Controller;

class PendudukController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $penduduks = Penduduk::latest()->get();

        return view('admin.penduduk.index', compact('penduduks'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.penduduk.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        Penduduk::create([

            'jumlah_penduduk' => $request->jumlah_penduduk,
            'laki_laki'       => $request->laki_laki,
            'perempuan'       => $request->perempuan,
            'sumber'          => $request->sumber,

        ]);

        return redirect()->route('penduduk.index');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data = Penduduk::findOrFail($id);

        return view('admin.penduduk.edit', compact('data'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $data = Penduduk::findOrFail($id);

        $data->update([

            'jumlah_penduduk' => $request->jumlah_penduduk,
            'laki_laki'       => $request->laki_laki,
            'perempuan'       => $request->perempuan,
            'sumber'          => $request->sumber,

        ]);

        return redirect()->route('penduduk.index');
    }

    // HAPUS
    public function destroy($id)
    {
        $data = Penduduk::findOrFail($id);

        $data->delete();

        return redirect()->route('penduduk.index');
    }
}