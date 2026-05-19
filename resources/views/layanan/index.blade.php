@extends('layouts.home.layouts')

@section('content')



<section class="layanan py-5">

    <div class="container py-5" style="margin-top:100px" class="py-5">

        <!-- Heading -->
        <div class="text-center mb-5">

            <h2 class="judul-section">
                INFORMASI PELAYANAN
            </h2>

        </div>

        <!-- Row -->
        <div class="row g-4">

           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('kelahiran') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/akta kelahiran.png') }}"
                     alt="KELAHIRAN">

            </div>

            <h5 class="judul-card">
                KELAHIRAN
            </h5>

        </div>

    </a>

</div>
      

            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('kematian') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/akta kematian.png') }}"
                     alt="KEMATIAN">

            </div>

            <h5 class="judul-card">
                KEMATIAN
            </h5>

        </div>

    </a>

</div>

               
            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('kk') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/akta perkawinan.png') }}"
                     alt="PERNIKAHAN">

            </div>

            <h5 class="judul-card">
                PERNIKAHAN
            </h5>

        </div>

    </a>

</div>

            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('perceraian') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/akta penceraian.png') }}"
                     alt="PERCERAIAN">

            </div>

            <h5 class="judul-card">
                PERCERAIAN
            </h5>

        </div>

    </a>

</div>

            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('pindah.datang') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/pindah datang.png') }}"
                     alt="PINDAH MASUK">

            </div>

            <h5 class="judul-card">
                PINDAH MASUK
            </h5>

        </div>

    </a>

</div>
          <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('pindah.keluar') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/pindah keluar.png') }}"
                     alt="PINDAH KELUAR">

            </div>

            <h5 class="judul-card">
                PINDAH KELUAR
            </h5>

        </div>

    </a>

</div>

            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('ubah.data') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/ubah data.png') }}"
                     alt="UBAH DATA">

            </div>

            <h5 class="judul-card">
                PERUBAHAN BIO DATA
            </h5>

        </div>

    </a>

</div>

        

            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('ktp') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/ktp el.png') }}"
                     alt="KTP- EL">

            </div>

            <h5 class="judul-card">
                KTP-EL
            </h5>

        </div>

    </a>

</div>

         
            <!-- Card 1 -->
           <div class="col-lg-3 col-md-4 col-6">

    <a href="{{ route('kk') }}"
       class="text-decoration-none">

        <div class="layanan-card">

            <div class="card-image">

                <img src="{{ asset('asset/image/kartu keluarga.png') }}"
                     alt="KK">

            </div>

            <h5 class="judul-card">
                KARTU KELUARGA
            </h5>

        </div>

    </a>

</div>

</section>

<style>

/* Section */
.layanan{
    background:#fff;
}

/* Judul */
.judul-section{
    font-size: 48px;
    font-weight: 800;
    color: #444;
    letter-spacing: 2px;
}

/* Card */
.layanan-card{
    text-align: center;
    transition: 0.3s ease;
}

/* Hover */
.layanan-card:hover{
    transform: translateY(-8px);
}

/* Box Gambar */
.card-image{
    border-radius: 8px;
    overflow: hidden;
    padding: 15px;
    transition: 0.3s;
}

/* Hover background */
.layanan-card:hover .card-image{
    background:#fff;
}

/* Gambar */
.card-image img{
    width: 100%;
    height: 180px;
    object-fit: contain;
}

/* Judul Card */
.judul-card{
    margin-top: 15px;
    font-size: 20px;
    font-weight: 600;
    color: #666;
}

/* Responsive */
@media(max-width:768px){

    .judul-section{
        font-size: 34px;
    }

    .card-image img{
        height: 130px;
    }

    .judul-card{
        font-size: 16px;
    }

}

</style>
@endsection