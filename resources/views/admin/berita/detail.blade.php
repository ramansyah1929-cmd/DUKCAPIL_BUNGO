@extends('layouts.layouts')

@section('content')
<h1>{{ $berita->judul }}</h1>

<img src="{{ asset('upload/'.$berita->gambar) }}"
     width="100%">

<p class="mt-3">

    {{ $berita->isi }}

</p>
@endsection