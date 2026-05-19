<style>
    .detail-berita {
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }

    .detail-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: 0.3s ease;
    }

    .detail-card:hover {
        transform: translateY(-3px);
    }

    .detail-gambar {
        width: 100%;
        height: 450px;
        object-fit: cover;
    }

    .detail-body {
        padding: 30px;
    }

    .detail-tanggal {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 15px;
        display: block;
    }

    .detail-judul {
        font-size: 34px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #212529;
        line-height: 1.4;
    }

    .detail-isi {
        font-size: 17px;
        line-height: 1.9;
        color: #444;
        text-align: justify;
    }

    @media (max-width: 768px) {
        .detail-gambar {
            height: 250px;
        }

        .detail-body {
            padding: 20px;
        }

        .detail-judul {
            font-size: 25px;
        }

        .detail-isi {
            font-size: 15px;
        }
    }
</style>

<div class="container mt-5 detail-berita">

    <div class="detail-card">

        <img src="{{ asset('berita/'.$berita->gambar) }}"
            class="detail-gambar">

        <div class="detail-body">

            <span class="detail-tanggal">
                {{ $berita->tanggal }}
            </span>

            <h1 class="detail-judul">
                {{ $berita->judul }}
            </h1>

            <div class="detail-isi">
                {!! nl2br(e($berita->isi)) !!}
            </div>

        </div>

    </div>

</div>