@extends('layouts.home.layouts')

@section('content')
<style>
  
.custom-sidebar {
    border: none;
    border-radius: 0;
}

.custom-sidebar .list-group-item {
    background-color: transparent;
    border: none;
    border-bottom: 1px solid #eef2f5; /* Garis pembatas tipis */
    color: #5a626a; /* Warna teks abu-abu gelap formal */
    font-size: 0.9rem;
    font-weight: 700; /* Font tebal sesuai gambar referensi */
    letter-spacing: 0.5px;
    padding: 15px 20px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.3s ease;
    border-right: 4px solid transparent; /* Standby border di kanan */
}

/* Hover State */
.custom-sidebar .list-group-item:hover {
    background-color: #f8f9fa;
    color: #1e3a60; /* Berubah ke dongker saat di-hover */
    padding-left: 25px; /* Efek geser interaktif */
}

/* Active State (Gaya Khas Website Pemkot/Dukcapil Surabaya) */
.custom-sidebar .list-group-item.active {
    background-color: #f4f7fa !important;
    color: #1a375d !important; /* Biru Navy Premium */
    border-color: #eef2f5;
    border-right: 4px solid #1a375d !important; /* Bar vertikal tebal di kanan */
    font-weight: 800;
}

/* Penataan Konten di Sisi Kanan */
.content-image {
    max-height: 450px;
    object-fit: cover;
    border: 1px solid #e3e8ec;
}

.content-text {
    color: #4a5568;
    line-height: 1.8;
    font-size: 1rem;
}

.tracking-wider {
    letter-spacing: 1px;
}
</style>

<section class="profile-section py-5" style="margin-top: 100px;">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-3 mb-4 mb-lg-0">
                <ul class="list-group custom-sidebar" id="profile-tabs">
                    <li class="list-group-item active" data-tab="sambutan" style="cursor: pointer;">
                        SAMBUTAN KEPALA DINAS
                    </li>
                    <li class="list-group-item" data-tab="visi" style="cursor: pointer;">
                        MOTTO, VISI, MISI PELAYANAN
                    </li>
                    <li class="list-group-item" data-tab="struktur" style="cursor: pointer;">
                        STRUKTUR ORGANISASI
                    </li>
                    <li class="list-group-item" data-tab="maklumat" style="cursor: pointer;">
                        MAKLUMAT PELAYANAN
                    </li>
                </ul>
            </div>

            <div class="col-lg-9">
                <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
                    
                    <div class="tab-content" id="sambutan">
                        @if(isset($profils['sambutan']))
                            <div class="text-center mb-4">
                                <img src="{{ asset('foto-profil/'.$profils['sambutan']->foto) }}" class="img-fluid rounded shadow-sm content-image" alt="Foto Sambutan">
                            </div>
                            <div class="content-text">{!! nl2br(e($profils['sambutan']->deskripsi)) !!}</div>
                        @else
                            <p class="text-muted text-center py-4">Data sambutan belum tersedia.</p>
                        @endif
                    </div>

                    <div class="tab-content d-none" id="visi">
                        @if(isset($profils['visi']))
                            <div class="text-center mb-4">
                                <img src="{{ asset('foto-profil/'.$profils['visi']->foto) }}" class="img-fluid rounded shadow-sm content-image" alt="Foto Visi Misi">
                            </div>
                            <div class="content-text">{!! nl2br(e($profils['visi']->deskripsi)) !!}</div>
                        @else
                            <p class="text-muted text-center py-4">Data visi misi belum tersedia.</p>
                        @endif
                    </div>

                    <div class="tab-content d-none" id="struktur">
                        @if(isset($profils['struktur']))
                            <div class="text-center mb-4">
                                <img src="{{ asset('foto-profil/'.$profils['struktur']->foto) }}" class="img-fluid rounded shadow-sm content-image" alt="Foto Struktur">
                            </div>
                            <div class="content-text">{!! nl2br(e($profils['struktur']->deskripsi)) !!}</div>
                        @else
                            <p class="text-muted text-center py-4">Data struktur organisasi belum tersedia.</p>
                        @endif
                    </div>

                    <div class="tab-content d-none" id="maklumat">
                        @if(isset($profils['maklumat']))
                            <div class="text-center mb-4">
                                <img src="{{ asset('foto-profil/'.$profils['maklumat']->foto) }}" class="img-fluid rounded shadow-sm content-image" alt="Foto Maklumat">
                            </div>
                            <div class="content-text">{!! nl2br(e($profils['maklumat']->deskripsi)) !!}</div>
                        @else
                            <p class="text-muted text-center py-4">Data maklumat belum tersedia.</p>
                        @endif
                    </div>
                
                </div> </div> </div> </div> </section>
<!-- JAVASCRIPT UNTUK MEMFUNGSIKAN TABS -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const listItems = document.querySelectorAll("#profile-tabs .list-group-item");
        const tabContents = document.querySelectorAll(".tab-content");

        listItems.forEach(item => {
            item.addEventListener("click", function () {
                // 1. Ubah status aktif di sidebar
                listItems.forEach(i => i.classList.remove("active"));
                this.classList.add("active");

                // 2. Ambil target id dari atribut data-tab
                const targetId = this.getAttribute("data-tab");

                // 3. Tampilkan tab yang dipilih, sembunyikan yang lain
                tabContents.forEach(content => {
                    if (content.id === targetId) {
                        content.classList.remove("d-none");
                    } else {
                        content.classList.add("d-none");
                    }
                });
            });
        });
    });
</script>
@endsection