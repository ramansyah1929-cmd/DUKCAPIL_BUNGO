@extends('layouts.Admin.master')

@section('title,Admin penduduk')

@section('content')

{{-- resources/views/admin/berita/index.blade.php --}}
<a href="{{ route('admin.berita.create') }}"
   class="btn btn-primary mb-3">

   Tambah Berita

</a>

<table class="table">

    <tr>
        <th>Judul</th>
        <th>Aksi</th>
    </tr>

    @foreach($beritas as $berita)

    <tr>

        <td>{{ $berita->judul }}</td>

        <td>

            <a href="{{ route('admin.berita.edit', $berita->id) }}"
               class="btn btn-warning">

               Edit

            </a>

            <form action="{{ route('admin.berita.delete', $berita->id) }}"
                  method="POST"
                  style="display:inline">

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