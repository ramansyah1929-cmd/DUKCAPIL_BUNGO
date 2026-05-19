<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('asset/icons/favicon-256x256.png') }}">
    <link rel="shortcut icon" href="{{ asset('asset/icons/favicon-256x256.png') }}">
    <title>Dukcapil Bungo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    {{-- aos --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- style css --}}
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
    {{-- icon --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



</head>
<body>

  {{-- Navbar --}}
  @include('layouts.home.Navbar')
  {{-- content --}}
  @yield('content')
  
  {{-- footer --}}
<footer class="footer">
  <div class="container">

    <!-- LEFT -->
    <div class="footer-col">
      <h2 class="logo">DISDUKCAPIL</h2>
      <h3>Informasi Kontak</h3>
      <p>📍Jl. RM Thaher No. 503, Komplek Kantor Bupati, Kelurahan Cadika, Kecamatan Rimbo Tengah, Muara Bungo, Jambi</p>
      <p>📞 0747-21111</p>
      <p>✉️ dukcapil.kabupatenbungo@gmail.com</p>
    </div>

    <!-- MIDDLE -->
    <div class="footer-col">
      <h3>Peta Lokasi</h3>
      <iframe 
   src="https://www.google.com/maps?q=disdukcapil+kabupaten+bungo&output=embed"
   width="100%" height="200" style="border:0; border-radius:10px;">
   </iframe>
    </div>

    <!-- RIGHT -->
    <div class="footer-col">
      <h3>Statistik Kunjungan</h3>
      <ul class="stats">
        <li>Hari Ini <span>-</span></li>
        <li>Minggu Ini <span>-</span></li>
        <li>Bulan Ini <span>-</span></li>
        <li>Total <span>-</span></li>
      </ul>

      <p class="survey-text">
        Apakah pelayanan Disdukcapil Kota Bungo di rasa puas?
      </p>

     
    </div>

  </div>
</footer>

  </section>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
  
   <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  
  <script>
document.addEventListener("DOMContentLoaded", function () {
    
    // =======================================================
    // 1. MENU TOGGLE NAVBAR RESPONSIF
    // =======================================================
    const toggleBtn = document.querySelector('#menu-toggle');
    const animatedIcon = document.querySelector('.animated-icon');

    if (toggleBtn && animatedIcon) {
        toggleBtn.addEventListener('click', function () {
            animatedIcon.classList.toggle('active');
        });
    }

    // =======================================================
    // 2. EFEK SCROLL NAVBAR
    // =======================================================
    const navbar = document.querySelector(".navbar");
    if (navbar) {
        window.addEventListener("scroll", () => {
            if (window.scrollY > 100){
                navbar.classList.add("scroll-nav-active","text-nav-active");
            } else {
                navbar.classList.remove("scroll-nav-active","text-nav-active");
            }
        });
    }

    // =======================================================
    // 3. LOGIKA SLIDER 1: PELAYANAN (Geser per Kartu / 170px)
    // =======================================================
  const wrapperPelayanan = document.querySelector(".right");
    
if (wrapperPelayanan) {
    const sliderPelayanan = wrapperPelayanan.querySelector(".slider");
    const btnPrevPelayanan = wrapperPelayanan.querySelector(".nav.prev");
    const btnNextPelayanan = wrapperPelayanan.querySelector(".nav.next");

    if (sliderPelayanan && btnPrevPelayanan && btnNextPelayanan) {
        let currentTranslate = 0;
        const stepDist = 170; // Lebar kartu 150px + margin kiri kanan 20px
        let autoSlideInterval; // Menyimpan ID interval

        // Fungsi untuk menggeser ke kanan (Next)
        const nextSlide = () => {
            const maxScroll = sliderPelayanan.scrollWidth - wrapperPelayanan.clientWidth;
            
            // Jika sudah mentok kanan, kembalikan ke awal (0)
            if (Math.abs(currentTranslate) >= maxScroll) {
                currentTranslate = 0;
            } else {
                currentTranslate -= stepDist;
                if (Math.abs(currentTranslate) > maxScroll) {
                    currentTranslate = -maxScroll; // Mentok kanan
                }
            }
            sliderPelayanan.style.transform = `translateX(${currentTranslate}px)`;
        };

        // Fungsi untuk menggeser ke kiri (Prev)
        const prevSlide = () => {
            currentTranslate += stepDist;
            if (currentTranslate > 0) {
                currentTranslate = 0; // Mentok kiri
            }
            sliderPelayanan.style.transform = `translateX(${currentTranslate}px)`;
        };

        // --- MANAJEMEN AUTO SLIDER ---
        
        // Fungsi untuk menjalankan auto-slide
        const startAutoSlide = () => {
            autoSlideInterval = setInterval(nextSlide, 3000); // Geser otomatis setiap 3 detik (3000ms)
        };

        // Fungsi untuk menghentikan auto-slide
        const stopAutoSlide = () => {
            clearInterval(autoSlideInterval);
        };

        // Fungsi untuk mereset timer saat tombol diklik manual
        const resetAutoSlide = () => {
            stopAutoSlide();
            startAutoSlide();
        };

        // --- EVENT LISTENERS ---

        // Klik Manual
        btnNextPelayanan.addEventListener("click", () => {
            nextSlide();
            resetAutoSlide(); 
        });

        btnPrevPelayanan.addEventListener("click", () => {
            prevSlide();
            resetAutoSlide();
        });

        // Pause otomatis saat mouse diarahkan ke dalam slider
        wrapperPelayanan.addEventListener("mouseenter", stopAutoSlide);
        wrapperPelayanan.addEventListener("mouseleave", startAutoSlide);

        // Jalankan pertama kali
        startAutoSlide();
    }
}

    // =======================================================
    // 4. LOGIKA SLIDER 2: GALERI FOTO (Geser 100% + Dots)
    // =======================================================
   const galeriContainer = document.querySelector(".slider-wrapper");
    
if (galeriContainer) {
    const sliderGaleri = galeriContainer.querySelector(".slider");
    const slidesGaleri = galeriContainer.querySelectorAll(".slide");
    const prevBtnGaleri = galeriContainer.querySelector(".nav.prev");
    const nextBtnGaleri = galeriContainer.querySelector(".nav.next");
    const dotsContainer = document.querySelector(".dots");

    if (sliderGaleri && prevBtnGaleri && nextBtnGaleri) {
        let currentIndex = 0;
        const totalSlides = slidesGaleri.length;
        let autoSlideTimer; // Tempat menyimpan timer otomatis

        // Membuat Dots secara otomatis
        if (totalSlides > 0 && dotsContainer) {
            dotsContainer.innerHTML = ""; // Bersihkan isi awal jika ada
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement("div");
                dot.classList.add("dot");
                if (i === 0) dot.classList.add("active");
                
                dot.addEventListener("click", () => {
                    changeSlide(i);
                    resetAutoSlide(); // Reset timer saat dot diklik
                });
                dotsContainer.appendChild(dot);
            }
        }

        // Fungsi menggeser halaman galeri
        function changeSlide(index) {
            if (index >= totalSlides) currentIndex = 0;
            else if (index < 0) currentIndex = totalSlides - 1;
            else currentIndex = index;

            sliderGaleri.style.transform = `translateX(-${currentIndex * 100}%)`;

            if (dotsContainer) {
                const allDots = dotsContainer.querySelectorAll(".dot");
                allDots.forEach((dot, i) => {
                    dot.classList.toggle("active", i === currentIndex);
                });
            }
        }

        // --- FITUR AUTO SLIDER DITAMBAHKAN DI SINI ---
        
        // 1. Fungsi untuk memulai auto slide
        function startAutoSlide() {
            autoSlideTimer = setInterval(() => {
                changeSlide(currentIndex + 1);
            }, 3000); // 3000 ms = 3 detik (silakan ganti angka ini sesuai kebutuhan)
        }

        // 2. Fungsi untuk menghentikan dan mengulang timer (jika ada interaksi user)
        function resetAutoSlide() {
            clearInterval(autoSlideTimer);
            startAutoSlide();
        }

        // Jalankan auto slide untuk pertama kalinya
        startAutoSlide();

        // ---------------------------------------------

        nextBtnGaleri.addEventListener("click", () => {
            changeSlide(currentIndex + 1);
            resetAutoSlide(); // Reset timer saat tombol next diklik
        });

        prevBtnGaleri.addEventListener("click", () => {
            changeSlide(currentIndex - 1);
            resetAutoSlide(); // Reset timer saat tombol prev diklik
        });
    }
}

    // =======================================================
    // 5. INISIALISASI AOS ANIMATION
    // =======================================================
    if (typeof AOS !== "undefined") {
        AOS.init();
    }

});
</script>
</body>
</html>