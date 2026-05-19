
@extends('layouts.home.layouts')
@section('content')
{{-- Navbar --}}
<section id="hero" class="px-0">
</section>

    <!-- CARD 1 -->
   <div class="container py-5">
  <div class="row g-4">
     

    <!-- CARD 1 -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card-custom bg-primary text-black">
        
        <div class="content">
          <h5>Jumlah Penduduk</h5>

          <h2>
            {{ number_format($data->jumlah_penduduk ?? 0, 0) }}
          </h2>

          <small>
            {{ $data->sumber ?? '-' }}
          </small>
        </div>

        <img src="{{ asset('asset/image/org.rame.png') }}"
             class="icon-big">
      </div>
    </div>

    <!-- CARD 2 -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card-custom">

        <div class="content">
          <h5>Laki-Laki</h5>

          <h2>
            {{ number_format($data->laki_laki ?? 0, 0) }}
          </h2>

          <small>
            {{ $data->sumber ?? '-' }}
          </small>
        </div>

        <img src="{{ asset('asset/image/home_jumduk_laki.png') }}"
             class="icon-big">
      </div>
    </div>

    <!-- CARD 3 -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card-custom">

        <div class="content">
          <h5>Perempuan</h5>

          <h2>
            {{ number_format($data->perempuan ?? 0, 0) }}
          </h2>

          <small>
            {{ $data->sumber ?? '-' }}
          </small>
        </div>

        <img src="{{ asset('asset/image/home_jumduk_perempuan.png') }}"
             class="icon-big">
      </div>
    </div>

  </div>
</div>
{{-- persyaratan --}}
<section class="pelayanan">

  <h2>INFORMASI PELAYANAN</h2>

  <div class="wrapper">

    <!-- KIRI -->
    <div class="left">
      <h1>
        APA SAJA <br>
        PELAYANAN <br>
        DISDUKCAPIL?
      </h1>
    </div>

    <!-- GARIS -->
    <div class="divider"></div>

    
    
    <!-- KANAN (SLIDER) -->
    <div class="right">
      <div class="slider">
        <button class="nav prev">&#10094;</button>

        <div class="card pelayanan">
          <a href="/kelahiran">
          <img src="{{ asset('asset/image/akta kelahiran.png') }}">
          </a>
          <p>KELAHIRAN</p>
        </div>

        <div class="card pelayanan">
          <a href="/kematian">
          <img src="{{ asset('asset/image/akta kematian.png') }}">
          </a>
          <p>KEMATIAN</p>
        </div>

        <div class="card pelayanan">
          <a href="/perkawinan">
         <img src="{{ asset('asset/image/akta perkawinan.png') }}" >
          </a>
          <p>PERKAWINAN</p>
        </div>

        <div class="card pelayanan">
          <a href="/perceraian">
          <img src="{{ asset('asset/image/akta penceraian.png') }}">
           </a>
          <p>PERCERAIAN</p>
        </div>

        <div class="card pelayanan">
          <a href="/pindah-datang">
         <img src="{{ asset('asset/image/pindah datang.png') }}">
          </a>
      <p>PINDAH DATANG</p>
        </div>

        <div class="card pelayanan">
          <a href="/pindah-keluar">
            <img src="{{ asset('asset/image/pindah keluar.png') }}">
             </a>
      <p>PINDAH KELUAR</p>
        </div>

        <div class="card pelayanan">
          <a href="/ubah-data">
         <img src="{{ asset('asset/image/ubah data.png') }}">
          </a>
      <p>PERUBAHAN BIODATA</p>
        </div>

        <div class="card pelayanan">
          <a href="/ktp">
        <img src="{{ asset('asset/image/ktp el.png') }}">
         </a>
      <p>KTP-EL</p>
        </div>

        <div class="card pelayanan">
          <a href="/kk">
           <img src="{{ asset('asset/image/kartu keluarga.png') }}">
            </a>
      <p>KARTU KELUARGA</p>
        </div>

      </div>

      <button class="nav next">&#10095;</button>

    </div>

  </div>

  <p class="desc">
    Informasi Standar Pelayanan Dinas Kependudukan dan Pencatatan Sipil Kota Bungo
  </p>

 <a href="{{ asset('pdf/alur pemohonan.pdf') }}" 
   download
   class="btn btn-primary">
   DOWNLOAD STANDAR PELAYANAN
</a>
</section>


    <div class="container mt-1">
        <div class="border-start border-success border-4 ps-3 mb-4">
            <h2 class="fw-bold text-uppercase m-0" style="letter-spacing: 1px;">Berita Terbaru</h2>
            <p class="text-muted small m-0">Informasi dan dokumentasi kegiatan terkini</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($beritas as $berita)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm overflow-hidden card-hover" style="transition: transform 0.3s ease, box-shadow 0.3s ease; border-radius: 12px;">
                    
                    <div class="position-relative overflow-hidden" style="height: 220px;">
                        <img src="{{ asset('berita-kami/'.$berita->gambar) }}" 
                             class="card-img-top w-100 h-100 object-fit-cover" 
                             alt="{{ $berita->judul }}"
                             style="transition: transform 0.5s ease;">
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex align-items-center text-muted small mb-2">
                            <i class="bi bi-calendar3 me-2 text-success"></i>
                            <span>{{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}</span>
                        </div>

                        <h5 class="card-title fw-bold text-dark lh-base mb-3 text-truncate-2" style="height: 4rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                            {{ $berita->judul }}
                        </h5>

                        @if(isset($berita->isi))
                        <p class="card-text text-muted small mb-4 text-truncate-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ strip_tags($berita->isi) }}
                        </p>
                        @endif

                        <div class="mt-auto pt-2 border-top border-light">
                            <a href="{{ route('berita.show', $berita->slug) }}" 
                               class="btn btn-link text-success text-decoration-none fw-bold p-0 d-flex align-items-center justify-content-between text-uppercase small" 
                               style="letter-spacing: 0.5px;">
                                <span>Baca Selengkapnya</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    </div>
    
<style>
    /* Efek ketika card disorot mouse */
    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
    }
    /* Efek gambar sedikit membesar saat card di-hover */
    .card-hover:hover img {
        transform: scale(1.05);
    }
    /* Efek panah bergeser saat tombol disorot */
    .card-hover:hover .transition-arrow {
        transform: translateX(5px);
        transition: transform 0.2s ease;
    }
</style>

{{-- video --}}
<section class="video-section">
  <div class="container">

    <div class="heading text-center">
      <span class="subtitle">VIDEO KAMI</span>
      <h2>Publikasi Video</h2>
      <p class="desc">Informasi dan dokumentasi kegiatan terbaru dari Dukcapil Bungo</p>
    </div>

    <div class="video-wrapper">

      @foreach($videos as $video) 
        <div class="video-card">

            <iframe 
                src="{{ $video->link_video }}"
                allowfullscreen>
            </iframe>

            <h5>{{ $video->judul }}</h5>

        </div>
     @endforeach
        
  
     
  </div>
</section>
{{-- foto --}}
<section class="galeri">
    <div class="container"> 
        <p class="subtitle">GALERI FOTO</p>
        <h2 class="title">Foto Kami</h2>

        <div class="slider-wrapper">
            <!-- Tombol Navigasi Kiri -->
            <button class="nav prev" aria-label="Previous slide">&#10094;</button>

            <!-- Jendela Slider -->
            <div class="slider-track">
                <div class="slider">
                    @foreach($galeris as $item)
                    <div class="slide">
                        <img src="{{ asset('galeri/'.$item->foto) }}" alt="Galeri">
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Tombol Navigasi Kanan -->
            <button class="nav next" aria-label="Next slide">&#10095;</button>
        </div>

        <!-- Indikator Dots -->
        <div class="dots"></div> 
    </div>
</section>

@endsection
