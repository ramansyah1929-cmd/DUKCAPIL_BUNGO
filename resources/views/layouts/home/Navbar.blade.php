 <nav class="navbar navbar-expand-lg py-1 fixed-top 
{{ request()->is('/') ? '' : 'scroll-nav-active' }}">
  <div class="container">

   <a class="navbar-brand logo-navbar" href="#">
    <img src="{{ asset('asset/icons/favicon-256x256.png') }}" height="55" alt="">

    <img src="{{ asset('asset/icons/android-chrome-512x512.png') }}" height="80" alt="">
</a>
<button class="navbar-toggler border-0 shadow-none"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        id="menu-toggle">

    <div class="animated-icon">
        <span></span>
        <span></span>
        <span></span>
    </div>

</button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

        <!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<li class="nav-item">
    <a class="nav-link active" href="/">

        <i class="bi bi-house-door-fill me-1"></i>
        Beranda

    </a>
</li>

<li class="nav-item">

    <a class="nav-link" href="{{ route('berita.index') }}">

        <i class="bi bi-newspaper me-1"></i>

        Berita

    </a>

</li>

<li class="nav-item">
    <a class="nav-link"href="{{ route('profil.index') }}">

        <i class="bi bi-people-fill me-1"></i>
        Tentang Kami

    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('layanan.index') }}">

        <i class="bi bi-file-earmark-text-fill me-1"></i>
        Persyaratan Layanan

    </a>
</li>
      </ul>

    </div>

  </div>

</nav>