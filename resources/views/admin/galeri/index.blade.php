@extends('layouts.Admin.master')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">

        <h3>Data Galeri</h3>

        <a href="{{ route('galeri.create') }}"
           class="btn btn-primary">

            Tambah Foto

        </a>

    </div>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>No</th>
                <th>Foto</th>
                <th>Judul</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($galeris as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td width="150">

                    <img src="{{ asset('galeri/'.$item->foto) }}"
                         width="120">

                </td>

                <td>{{ $item->judul }}</td>

                <td>

                    <a href="{{ route('galeri.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('galeri.delete', $item->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection