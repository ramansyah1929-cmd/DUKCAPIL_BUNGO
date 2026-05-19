@extends('layouts.Admin.master')
 
@section('content')


<div class="container">

    <h3>Tambah Video</h3>

    <form action="{{ route('video.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label>Judul</label>

            <input type="text"
                   name="judul"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"></textarea>

        </div>

        <div class="mb-3">

            <label>Link Video YouTube</label>

            <input type="text"
                   name="link_video"
                   class="form-control"
                   placeholder="https://www.youtube.com/embed/xxxxx">

        </div>

        <button class="btn btn-primary">

            Simpan Video

        </button>

    </form>

</div>

@endsection