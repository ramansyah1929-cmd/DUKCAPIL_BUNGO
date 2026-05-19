@extends('layouts.Admin.master')


@section('content')

<form action="{{ route('admin.profil.store') }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<select name="tab"
        class="form-control mb-3">

<option value="sambutan">Sambutan</option>
<option value="visi">Visi Misi</option>
<option value="struktur">Struktur</option>
<option value="maklumat">Maklumat</option>

</select>

<input type="file"
       name="foto"
       class="form-control mb-3">

<textarea name="deskripsi"
          rows="10"
          class="form-control mb-3"></textarea>

<button class="btn btn-primary">

Simpan

</button>

</form>

@endsection