<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProfilController extends Controller
{
    // =========================
    // ADMIN
    // =========================

    public function adminIndex()
    {
        $profils = Profil::all();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $foto = null;

        if($request->hasFile('foto')){

            if(!file_exists(public_path('foto-profil'))){

                mkdir(public_path('foto-profil'), 0777, true);
            }

            $foto = time().'.'.$request->foto->extension();

            $request->foto->move(
                public_path('foto-profil'),
                $foto
            );
        }

        Profil::create([

            'tab' => $request->tab,

            'foto' => $foto,

            'deskripsi' => $request->deskripsi

        ]);

        return redirect()->route('profil.index');
    }

    public function edit($id)
    {
        $profil = Profil::findOrFail($id);

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $profil = Profil::findOrFail($id);

        $foto = $profil->foto;

        if($request->hasFile('foto')){

            if(
                $profil->foto &&
                file_exists(public_path('foto-profil/'.$profil->foto))
            ){

                unlink(public_path('foto-profil/'.$profil->foto));
            }

            $foto = time().'.'.$request->foto->extension();

            $request->foto->move(
                public_path('foto-profil'),
                $foto
            );
        }

        $profil->update([

            'tab' => $request->tab,

            'foto' => $foto,

            'deskripsi' => $request->deskripsi

        ]);

        return redirect()->route('profil.index');
    }

    public function destroy($id)
    {
        $profil = Profil::findOrFail($id);

        if(
            $profil->foto &&
            file_exists(public_path('foto-profil/'.$profil->foto))
        ){

            unlink(public_path('foto-profil/'.$profil->foto));
        }

        $profil->delete();

        return redirect()->route('admin.profil.index');
    }

    // =========================
    // USER
    // =========================

    public function userIndex()
    {
        $profils = Profil::all()->keyBy('tab');

        return view('profil.index', compact('profils'));
    }
}