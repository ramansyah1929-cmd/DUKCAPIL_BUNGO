@extends('layouts.Admin.master')

@section('title,Admin Video')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">

        <h3>Data Video</h3>

        <a href="{{ route('video.create') }}"
           class="btn btn-primary">

            Tambah Video

        </a>

    </div>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>No</th>
                <th>Judul</th>
                <th>Video</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($videos as $video)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $video->judul }}</td>

                <td width="300">

                    <iframe width="250"
                            height="150"
                            src="{{ $video->link_video }}"
                            allowfullscreen>
                    </iframe>

                </td>

                <td>

                    <a href="{{ route('video.edit', $video->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('video.delete', $video->id) }}"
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