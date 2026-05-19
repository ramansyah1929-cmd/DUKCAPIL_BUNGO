@extends('layouts.Admin.master')

@section('title,Admin penduduk')

@section('content')

<form action="/berita/update/{{ $berita->id }}"
      method="POST"
      enctype="multipart/form-data">

@csrf
@method('PUT')

<input type="text"
       name="judul"
       value="{{ $berita->judul }}"
       class="form-control mb-3">

<input type="date"
       name="tanggal"
       value="{{ $berita->tanggal }}"
       class="form-control mb-3">

<input type="file"
       name="gambar"
       class="form-control mb-3">

<textarea name="isi"
          class="form-control mb-3"
          rows="10">{{ $berita->isi }}</textarea>

<button class="btn btn-primary">

    Update

</button>

</form>
@endsection