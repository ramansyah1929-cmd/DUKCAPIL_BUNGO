@extends('layouts.Admin.master')

@section('title,Admin penduduk')

@section('content')

<a href="{{ route('admin.profil.create') }}"
   class="btn btn-primary mb-3">

    Tambah Profil

</a>

<table class="table">

<tr>
    <th>No</th>
    <th>Tab</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>

@foreach($profils as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->tab }}</td>

<td>

<img src="{{ asset('foto-profil/'.$item->foto) }}"
     width="120">

</td>

<td>

<a href="{{ route('admin.profil.edit', $item->id) }}"
   class="btn btn-warning">

   Edit

</a>

<form action="{{ route('admin.profil.delete', $item->id) }}"
      method="POST"
      class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger">

Hapus

</button>

</form>

</td>

</tr>

@endforeach

</table>
@endsection