@extends('layouts.Admin.master')

@section('title,Admin penduduk')

@section('content')

<form action="{{ route('admin.berita.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="text"
           name="judul"
           class="form-control mb-3"
           placeholder="Judul">

    <input type="date"
           name="tanggal"
           class="form-control mb-3">

    <input type="file"
           name="gambar"
           class="form-control mb-3">

    <textarea name="isi"
              rows="10"
              class="form-control mb-3"></textarea>

    <button class="btn btn-success">

        Simpan

    </button>

</form>
@endsection