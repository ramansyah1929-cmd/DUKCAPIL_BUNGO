@extends('layouts.Admin.master')

@section('content')

<div class="container">

    <h3>Tambah Foto</h3>

    <form action="{{ route('galeri.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">

            <label>Judul</label>

            <input type="text"
                   name="judul"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Foto</label>

            <input type="file"
                   name="foto"
                   class="form-control">

        </div>

        <button class="btn btn-primary">

            Simpan Foto

        </button>

    </form>

</div>

@endsection