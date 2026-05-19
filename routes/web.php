<?php
use App\Models\Pelayanan;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelayananController;
use App\Http\Controllers\PendudukController;
use App\Models\Penduduk;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\LayananDetailController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AdminLayananController;
 


 

// home utama
Route::get('/', [HomeController::class, 'index']);




// AUT LOGIN
// ======================
// GUEST (belum login)
// ======================

Route::middleware('guest')->group(function () {

    // halaman login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    // proses login
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');
});

// ======================
// AUTH (sudah login)
// ======================

Route::middleware('auth')->group(function () {

    // dashboard
    Route::get('/dashboard', [AuthController::class, 'index'])
        ->name('dashboard');

    // logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// penduduk
Route::get('/admin/penduduk', [PendudukController::class, 'index'])
    ->name('penduduk.index');

Route::get('/admin/penduduk/create', [PendudukController::class, 'create'])
    ->name('penduduk.create');

Route::post('/admin/penduduk/store', [PendudukController::class, 'store'])
    ->name('penduduk.store');

Route::get('/admin/penduduk/edit/{id}', [PendudukController::class, 'edit'])
    ->name('penduduk.edit');

Route::put('/admin/penduduk/update/{id}', [PendudukController::class, 'update'])
    ->name('penduduk.update');

Route::delete('/admin/penduduk/delete/{id}', [PendudukController::class, 'destroy'])
    ->name('penduduk.delete');


// video

Route::get('/admin/video', [VideoController::class, 'index'])
    ->name('video.index');

Route::get('/admin/video/create', [VideoController::class, 'create'])
    ->name('video.create');

Route::post('/admin/video/store', [VideoController::class, 'store'])
    ->name('video.store');

Route::get('/admin/video/edit/{id}', [VideoController::class, 'edit'])
    ->name('video.edit');

Route::put('/admin/video/update/{id}', [VideoController::class, 'update'])
    ->name('video.update');

Route::delete('/admin/video/delete/{id}', [VideoController::class, 'destroy'])
    ->name('video.delete');

    //Galeri 
Route::get('/admin/galeri', [GaleriController::class, 'index'])
    ->name('galeri.index');

Route::get('/admin/galeri/create', [GaleriController::class, 'create'])
    ->name('galeri.create');

Route::post('/admin/galeri/store', [GaleriController::class, 'store'])
    ->name('galeri.store');

Route::get('/admin/galeri/edit/{id}', [GaleriController::class, 'edit'])
    ->name('galeri.edit');

Route::put('/admin/galeri/update/{id}', [GaleriController::class, 'update'])
    ->name('galeri.update');

Route::delete('/admin/galeri/delete/{id}', [GaleriController::class, 'destroy'])
    ->name('galeri.delete');


// BERITA
// 1. GRUP ADMIN (Sebaiknya taruh di atas agar dideteksi lebih dulu jika ada kecocokan)
Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/berita', [BeritaController::class, 'adminIndex'])->name('berita.index');
    
    // Rute statis (/create) WAJIB di atas rute yang menggunakan parameter/ID jika ada
    Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
    
    Route::get('/berita/edit/{id}', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/update/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/delete/{id}', [BeritaController::class, 'destroy'])->name('berita.delete');
});

// 2. USER UMUM
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');

// Rute dengan parameter liar ({slug}) WAJIB ditaruh paling bawah
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');


// =====================
// ADMIN
// =====================
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/profil', [ProfilController::class, 'adminIndex'])
        ->name('profil.index');

    Route::get('/profil/create', [ProfilController::class, 'create'])
        ->name('profil.create');

    Route::post('/profil/store', [ProfilController::class, 'store'])
        ->name('profil.store');

    Route::get('/profil/edit/{id}', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil/update/{id}', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::delete('/profil/delete/{id}', [ProfilController::class, 'destroy'])
        ->name('profil.delete');

});

Route::get('/profil', [ProfilController::class, 'userIndex'])
    ->name('profil.index');
// =====================
// USER
// =====================
Route::get('/profil', [ProfilController::class, 'userIndex'])
    ->name('profil.index');


// Tampilan Publik
Route::get('/layanan', [LayananController::class, 'index'])
    ->name('layanan.index');

Route::view('/kelahiran', 'persyaratan.kelahiran')->name('kelahiran');

Route::view('/kematian', 'persyaratan.kematian')->name('kematian');

Route::view('/perkawinan', 'persyaratan.perkawinan')->name('perkawinan');

Route::view('/perceraian', 'persyaratan.perceraian')->name('perceraian');

Route::view('/pindah-datang', 'persyaratan.pindah-datang')->name('pindah.datang');

Route::view('/pindah-keluar', 'persyaratan.pindah-keluar')->name('pindah.keluar');

Route::view('/ubah-data', 'persyaratan.ubah-data')->name('ubah.data');

Route::view('/ktp', 'persyaratan.ktp')->name('ktp');

Route::view('/kk', 'persyaratan.kk')->name('kk');