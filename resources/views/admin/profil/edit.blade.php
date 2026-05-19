@extends('layouts.Admin.master')

@section('content')

<div class="container-fluid">

    <!-- Judul -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h3 class="mb-0 text-gray-800">
            Edit Profil
        </h3>

    </div>

    <!-- Card -->
    <div class="card shadow mb-4">

        <div class="card-body">

            <!-- Alert -->
            @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

            @endif

            <!-- Error -->
            @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif

            <!-- Form -->
            <form action="{{ route('admin.profil.update', $profil->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Judul
                    </label>

                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul', $profil->judul) }}"
                           required>

                </div>

                <!-- Foto Lama -->
                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Foto Saat Ini
                    </label>

                    <br>

                    @if($profil->foto)

                    <img src="{{ asset('profil/'.$profil->foto) }}"
                         alt=""
                         class="img-fluid rounded shadow-sm mb-3"
                         style="max-height:200px; object-fit:cover;">

                    @else

                    <p class="text-muted">
                        Belum ada foto
                    </p>

                    @endif

                </div>

                <!-- Upload Foto -->
                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Upload Foto Baru
                    </label>

                    <input type="file"
                           name="foto"
                           class="form-control">

                    <small class="text-muted">

                        Kosongkan jika tidak ingin mengganti foto

                    </small>

                </div>

                <!-- Deskripsi -->
                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              rows="10"
                              class="form-control"
                              required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>

                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-success">

                        <i class="fas fa-save"></i>
                        Update

                    </button>

                    <a href="{{ route('admin.profil.edit') }}"
                       class="btn btn-secondary">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection