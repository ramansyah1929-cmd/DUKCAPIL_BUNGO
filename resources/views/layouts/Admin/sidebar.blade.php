  <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Dukcapil <sup>Bungo</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

          <!-- Dashboard -->
<li class="nav-item">
    <a class="nav-link" href="/">

        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>

    </a>
</li>

<hr class="sidebar-divider">

<div class="sidebar-heading">
    Interface
</div>

<!-- Penduduk -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('penduduk.index') }}">


        <i class="bi bi-people-fill"></i>
        <span>Penduduk</span>

    </a>
</li>

<hr class="sidebar-divider">

<!-- Berita -->
<li class="nav-item">
    <a class="nav-link"href="{{ route('admin.berita.index') }}">


        <i class="bi bi-newspaper"></i>
        <span>Berita</span>

    </a>
</li>

<hr class="sidebar-divider">

<!-- Video -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('video.index') }}">

        <i class="bi bi-camera-video-fill"></i>
        <span>Video</span>

    </a>
</li>

<hr class="sidebar-divider">

<!-- Foto -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('galeri.index') }}">


        <i class="bi bi-images"></i>
        <span>Foto</span>

    </a>
</li>

<hr class="sidebar-divider">

<!-- About -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.profil.index') }}">
        <i class="bi bi-info-circle-fill"></i>
        <span>About</span>

    </a>
</li>


<hr class="sidebar-divider d-none d-md-block">

<!-- Sidebar Toggler -->
<div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0"
            id="sidebarToggle">
    </button>
</div>

        </ul>
        <!-- End of Sidebar -->
