@extends('layouts.Admin.master')

@section('content')

<div class="container">

    <h3>Tambah Data Penduduk</h3>

    <form action="{{ route('penduduk.store') }}"
          method="POST">

        @csrf

        
        <div class="mb-3">
            <label>Laki-Laki</label>
            <input type="number"
            name="laki_laki"
            class="form-control">
        </div>

        
        <div class="mb-3">
            <label>Perempuan</label>
            <input type="number"
            name="perempuan"
            class="form-control">
        </div>
        
        <div class="mb-3">
            <label>Jumlah Penduduk</label>
            <input type="number"
                   name="jumlah_penduduk"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Sumber</label>
            <input type="text"
                   name="sumber"
                   class="form-control">
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>

    </form>

</div>

@endsection