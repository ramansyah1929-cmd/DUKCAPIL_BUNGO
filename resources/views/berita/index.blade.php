@extends('layouts.home.layouts')

@section('content')
{{-- berita --}}
<section class="berita py-5" style="margin-top:100px;">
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
</section> <style>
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
@endsection