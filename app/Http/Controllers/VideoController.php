<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VideoController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $videos = Video::all();

        return view('admin.video.index', compact('videos'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.video.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        Video::create([

            'judul' => $request->judul,
            'link_video' => $request->link_video

        ]);

        return redirect()->route('video.index');
    }

    // FORM EDIT
    public function edit($id)
    {
        $video = Video::findOrFail($id);

        return view('admin.video.edit', compact('video'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $video->update([

            'judul' => $request->judul,
            'link_video' => $request->link_video

        ]);

        return redirect()->route('video.index');
    }

    // HAPUS
    public function destroy($id)
    {
        Video::destroy($id);

        return redirect()->route('video.index');
    }
}