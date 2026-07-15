<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BeritaController;
use App\Http\Controllers\Frontend\GaleriController;
use App\Http\Controllers\Frontend\TransparansiController;
use App\Http\Controllers\Frontend\AnggaranController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\PengajuanSuratController as WargaPengajuanSuratController;
use App\Http\Controllers\Warga\PengaduanController as WargaPengaduanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\JenisSuratController as AdminJenisSuratController;
use App\Http\Controllers\Admin\SyaratSuratController as AdminSyaratSuratController;
use App\Http\Controllers\Admin\PengajuanSuratController as AdminPengajuanSuratController;
use App\Http\Controllers\Admin\AnggaranController as AdminAnggaranController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\PerangkatDesaController as AdminPerangkatDesaController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VisiMisiController as AdminVisiMisiController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Frontend\UmkmController as FrontendUmkmController;
use App\Http\Controllers\Frontend\VisiMisiController as FrontendVisiMisiController;

/*
|--------------------------------------------------------------------------
| Public Routes (Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profile Desa Routes - Dipisah per halaman
Route::get('/profil-desa', [FrontendVisiMisiController::class, 'index'])->name('profil-desa');
Route::get('/sejarah', [FrontendVisiMisiController::class, 'sejarah'])->name('sejarah');
Route::get('/visi-misi', [FrontendVisiMisiController::class, 'visiMisi'])->name('visi-misi');
Route::get('/perangkat-desa', [FrontendVisiMisiController::class, 'perangkatDesa'])->name('perangkat-desa');

// Berita Public
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Galeri Public
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{slug}', [GaleriController::class, 'show'])->name('galeri.show');

// UMKM Desa
Route::get('/umkm', [FrontendUmkmController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{slug}', [FrontendUmkmController::class, 'show'])->name('umkm.show');

// Anggaran Desa
Route::get('/anggaran', [AnggaranController::class, 'index'])->name('anggaran.index');
Route::get('/anggaran/{anggaran}/preview', [AnggaranController::class, 'preview'])->name('anggaran.preview');
Route::get('/anggaran/{anggaran}/file', [AnggaranController::class, 'file'])->name('anggaran.file');
Route::get('/anggaran/{anggaran}/download', [AnggaranController::class, 'download'])->name('anggaran.download');

// Kontak
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// Layanan
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');

/*
|--------------------------------------------------------------------------
| Auth Routes (Login, Register, Forgot Password)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Forgot Password
    Route::get('/forgot-password', [ResetPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ResetPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Warga Routes (Login Required + Role Warga)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [WargaDashboardController::class, 'profil'])->name('profil');
    Route::put('/profil', [WargaDashboardController::class, 'updateProfil'])->name('profil.update');
    
    // Pengajuan Surat
    Route::get('/pengajuan-surat', [WargaPengajuanSuratController::class, 'index'])->name('pengajuan-surat.index');
    Route::get('/pengajuan-surat/create', [WargaPengajuanSuratController::class, 'create'])->name('pengajuan-surat.create');
    Route::post('/pengajuan-surat', [WargaPengajuanSuratController::class, 'store'])->name('pengajuan-surat.store');
    Route::get('/pengajuan-surat/{pengajuanSurat}', [WargaPengajuanSuratController::class, 'show'])->name('pengajuan-surat.show');
    
    // Pengaduan
    Route::get('/pengaduan', [WargaPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [WargaPengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [WargaPengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [WargaPengaduanController::class, 'show'])->name('pengaduan.show');

    // Profile
    Route::get('/profil', [WargaDashboardController::class, 'profil'])->name('profil');
    Route::get('/profil/edit', [WargaDashboardController::class, 'editProfil'])->name('profil.edit');  // ← Tambahkan baris ini
    Route::put('/profil', [WargaDashboardController::class, 'updateProfil'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Login Required + Role Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Berita
    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{berita}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{berita}', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');
    
    // Galeri (Program)
    Route::get('/galeri', [AdminGaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/create', [AdminGaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [AdminGaleriController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{galeri}/edit', [AdminGaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{galeri}', [AdminGaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{galeri}', [AdminGaleriController::class, 'destroy'])->name('galeri.destroy');

    // UMKM Desa
    Route::get('/umkm', [AdminUmkmController::class, 'index'])->name('umkm.index');
    Route::get('/umkm/create', [AdminUmkmController::class, 'create'])->name('umkm.create');
    Route::post('/umkm', [AdminUmkmController::class, 'store'])->name('umkm.store');
    Route::get('/umkm/{umkm}/edit', [AdminUmkmController::class, 'edit'])->name('umkm.edit');
    Route::put('/umkm/{umkm}', [AdminUmkmController::class, 'update'])->name('umkm.update');
    Route::delete('/umkm/{umkm}', [AdminUmkmController::class, 'destroy'])->name('umkm.destroy');

    // User Management
    Route::get('/users/export', [AdminUserController::class, 'export'])->name('users.export');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Jenis Surat (CRUD lengkap)
    Route::get('/jenis-surat', [AdminJenisSuratController::class, 'index'])->name('jenis-surat.index');
    Route::get('/jenis-surat/create', [AdminJenisSuratController::class, 'create'])->name('jenis-surat.create');
    Route::post('/jenis-surat', [AdminJenisSuratController::class, 'store'])->name('jenis-surat.store');
    Route::get('/jenis-surat/{jenisSurat}/edit', [AdminJenisSuratController::class, 'edit'])->name('jenis-surat.edit');
    Route::put('/jenis-surat/{jenisSurat}', [AdminJenisSuratController::class, 'update'])->name('jenis-surat.update');
    Route::delete('/jenis-surat/{jenisSurat}', [AdminJenisSuratController::class, 'destroy'])->name('jenis-surat.destroy');
    Route::get('/jenis-surat/{jenisSurat}', [AdminJenisSuratController::class, 'show'])->name('jenis-surat.show');
    
    // Syarat Surat (CRUD lengkap)
    Route::get('/syarat-surat', [AdminSyaratSuratController::class, 'index'])->name('syarat-surat.index');
    Route::get('/syarat-surat/create', [AdminSyaratSuratController::class, 'create'])->name('syarat-surat.create');
    Route::post('/syarat-surat', [AdminSyaratSuratController::class, 'store'])->name('syarat-surat.store');
    Route::get('/syarat-surat/{syaratSurat}/edit', [AdminSyaratSuratController::class, 'edit'])->name('syarat-surat.edit');
    Route::put('/syarat-surat/{syaratSurat}', [AdminSyaratSuratController::class, 'update'])->name('syarat-surat.update');
    Route::delete('/syarat-surat/{syaratSurat}', [AdminSyaratSuratController::class, 'destroy'])->name('syarat-surat.destroy');
    
    // Pengajuan Surat
    Route::get('/pengajuan-surat', [AdminPengajuanSuratController::class, 'index'])->name('pengajuan-surat.index');
    Route::get('/pengajuan-surat/{pengajuanSurat}', [AdminPengajuanSuratController::class, 'show'])->name('pengajuan-surat.show');
    Route::put('/pengajuan-surat/{pengajuanSurat}/verifikasi', [AdminPengajuanSuratController::class, 'verifikasi'])->name('pengajuan-surat.verifikasi');
    Route::get('/pengajuan-surat/{pengajuanSurat}/cetak', [AdminPengajuanSuratController::class, 'cetak'])->name('pengajuan-surat.cetak');
    
    // Anggaran (file-based)
    Route::get('/anggaran', [AdminAnggaranController::class, 'index'])->name('anggaran.index');
    Route::get('/anggaran/create', [AdminAnggaranController::class, 'create'])->name('anggaran.create');
    Route::post('/anggaran', [AdminAnggaranController::class, 'store'])->name('anggaran.store');
    Route::get('/anggaran/{anggaran}/edit', [AdminAnggaranController::class, 'edit'])->name('anggaran.edit');
    Route::put('/anggaran/{anggaran}', [AdminAnggaranController::class, 'update'])->name('anggaran.update');
    Route::delete('/anggaran/{anggaran}', [AdminAnggaranController::class, 'destroy'])->name('anggaran.destroy');
    Route::get('/anggaran/{anggaran}/download', [AdminAnggaranController::class, 'download'])->name('anggaran.download');
    Route::get('/anggaran/{anggaran}/file', [AdminAnggaranController::class, 'file'])->name('anggaran.file');
    Route::get('/anggaran/{anggaran}/preview', [AdminAnggaranController::class, 'preview'])->name('anggaran.preview');
    
    // Perangkat Desa
    Route::get('/perangkat-desa', [AdminPerangkatDesaController::class, 'index'])->name('perangkat-desa.index');
    Route::get('/perangkat-desa/create', [AdminPerangkatDesaController::class, 'create'])->name('perangkat-desa.create');
    Route::post('/perangkat-desa', [AdminPerangkatDesaController::class, 'store'])->name('perangkat-desa.store');
    Route::get('/perangkat-desa/{perangkatDesa}/edit', [AdminPerangkatDesaController::class, 'edit'])->name('perangkat-desa.edit');
    Route::put('/perangkat-desa/{perangkatDesa}', [AdminPerangkatDesaController::class, 'update'])->name('perangkat-desa.update');
    Route::delete('/perangkat-desa/{perangkatDesa}', [AdminPerangkatDesaController::class, 'destroy'])->name('perangkat-desa.destroy');

    // Visi & Misi
    Route::get('/visi-misi', [AdminVisiMisiController::class, 'index'])->name('visi-misi.index');
    Route::put('/visi-misi', [AdminVisiMisiController::class, 'update'])->name('visi-misi.update');
    
    // Pengaduan
    Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::put('/pengaduan/{pengaduan}/balas', [AdminPengaduanController::class, 'balas'])->name('pengaduan.balas');
});

// Profil Desa
Route::prefix('profil-desa')->name('profil.')->group(function () {
    Route::get('/sejarah', [FrontendVisiMisiController::class, 'sejarah'])->name('sejarah');
    Route::get('/visi-misi', [FrontendVisiMisiController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/geografis', [FrontendVisiMisiController::class, 'geografis'])->name('geografis');
    Route::get('/perangkat-desa', [FrontendVisiMisiController::class, 'perangkatDesa'])->name('perangkat-desa');
});