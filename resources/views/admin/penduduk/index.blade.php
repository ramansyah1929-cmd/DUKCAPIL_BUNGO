@extends('layouts.Admin.master')

@section('title,Admin penduduk')
 
@section('content')


    <div class="d-flex justify-content-between mb-3">

        <h3>Data Penduduk</h3>

        <a href="{{ route('penduduk.create') }}"
           class="btn btn-primary">

            Tambah Data

        </a>

    </div>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>No</th>
                <th>Jumlah Penduduk</th>
                <th>Laki-Laki</th>
                <th>Perempuan</th>
                <th>Sumber</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($penduduks as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ number_format($item->jumlah_penduduk) }}</td>

                <td>{{ number_format($item->laki_laki) }}</td>

                <td>{{ number_format($item->perempuan) }}</td>

                <td>{{ $item->sumber }}</td>

                <td>

                    <a href="{{ route('penduduk.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('penduduk.delete', $item->id) }}"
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
@endsection)
