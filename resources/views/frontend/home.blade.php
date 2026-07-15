@extends('layouts.app')

@section('title', 'Home - Desa Pekuncen')

@section('content')
    <!-- Hero Section -->
    @include('partials.frontend.hero', [
        'title' => 'Selamat Datang Di Website Desa Pekuncen',
        'subtitle' => 'Portal resmi desa untuk informasi dan layanan masyarakat.',
        'buttonText' => 'Lihat Layanan',
        'buttonLink' => route('layanan')
    ])

    <!-- Statistik -->
    <div class="container-custom -mt-16 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <div class="stat-card">
                <div class="w-14 h-14 bg-gradient-to-r from-teal-100 to-teal-200 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-users text-teal-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($demografi['total_penduduk'] ?? 0, 0, ',', '.') }}</h3>
                <p class="text-gray-500 text-sm">Total Penduduk</p>
            </div>
            <div class="stat-card">
                <div class="w-14 h-14 bg-gradient-to-r from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-male text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($demografi['laki_laki'] ?? 0, 0, ',', '.') }}</h3>
                <p class="text-gray-500 text-sm">Laki-laki</p>
            </div>
            <div class="stat-card">
                <div class="w-14 h-14 bg-gradient-to-r from-green-100 to-green-200 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-female text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($demografi['perempuan'] ?? 0, 0, ',', '.') }}</h3>
                <p class="text-gray-500 text-sm">Perempuan</p>
            </div>
            <div class="stat-card">
                <div class="w-14 h-14 bg-gradient-to-r from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-users-cog text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($demografi['jumlah_kk'] ?? 0, 0, ',', '.') }}</h3>
                <p class="text-gray-500 text-sm">Jumlah KK</p>
            </div>
        </div>
    </div>
    
    <!-- Berita Terbaru -->
    <div class="container-custom py-16 md:py-20">
        <div class="text-center mb-12">
            <h2 class="section-title">Berita</h2>
            <p class="section-subtitle">Informasi Berita seputar kegiatan dan pembangunan Desa Pekuncen</p>
            <div class="section-divider"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($beritaTerbaru ?? [] as $item)
                <div class="card group">
                    @if($item->thumbnail)
                        <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->judul }}" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-52 bg-gradient-to-r from-teal-400 to-blue-500 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-5xl"></i>
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="far fa-calendar-alt mr-2 text-teal-500"></i>
                            <span>{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-teal-600 transition">{{ $item->judul }}</h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit(strip_tags($item->konten), 120) }}</p>
                        <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition group">
                            Baca Selengkapnya
                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">Belum ada berita terbaru</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('berita.index') }}" class="btn-outline">
                Lihat Semua Berita
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
    
    <!-- Galeri Terbaru -->
    <div class="bg-gray-50 py-16 md:py-20">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="section-title">Galeri</h2>
                <p class="section-subtitle">Kumpulan dokumentasi foto kegiatan dan program desa</p>
                <div class="section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($galeriTerbaru ?? [] as $item)
                    <div class="card group overflow-hidden">
                        @if($item->thumbnail)
                            <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->judul }}" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-52 bg-gradient-to-r from-teal-400 to-blue-500 flex items-center justify-center">
                                <i class="fas fa-images text-white text-5xl"></i>
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <i class="far fa-calendar-alt mr-2 text-teal-500"></i>
                                <span>{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-teal-600 transition">{{ $item->judul }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit(strip_tags($item->deskripsi), 120) }}</p>
                            <a href="{{ route('galeri.show', $item->slug) }}" class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition">
                                Lihat Galeri
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada galeri terbaru</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('galeri.index') }}" class="btn-outline">
                    Lihat Semua Galeri
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- UMKM Terbaru -->
    <div class="py-16 md:py-20">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="section-title">UMKM Desa</h2>
                <p class="section-subtitle">Temukan usaha dan kuliner lokal di Desa Pekuncen</p>
                <div class="section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($umkmTerbaru ?? [] as $item)
                    <div class="card group overflow-hidden">
                        @if($item->thumbnail)
                            <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->nama }}" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-52 bg-gradient-to-r from-amber-400 to-orange-500 flex items-center justify-center">
                                <i class="fas fa-store text-white text-5xl"></i>
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <i class="far fa-calendar-alt mr-2 text-teal-500"></i>
                                <span>{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-teal-600 transition">{{ $item->nama }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit(strip_tags($item->deskripsi), 120) }}</p>
                            <a href="{{ route('umkm.show', $item->slug) }}" class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition">
                                Lihat UMKM
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <i class="fas fa-store text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada UMKM terbaru</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('umkm.index') }}" class="btn-outline">
                    Lihat Semua UMKM
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Layanan Unggulan -->
<div class="bg-gradient-to-b from-gray-50 to-white py-16 md:py-20">
    <div class="container-custom">
        <div class="text-center mb-12">
            <h2 class="section-title">Layanan Masyarakat</h2>
            <p class="section-subtitle">Kemudahan layanan online untuk masyarakat Desa Pekuncen</p>
            <div class="section-divider"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="service-card">
                <div class="w-20 h-20 bg-gradient-to-r from-teal-100 to-teal-200 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-envelope-open-text text-teal-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Pengajuan Surat Online</h3>
                <p class="text-gray-600">Pengajuan surat menyurat secara online tanpa harus datang ke kantor desa.</p>
                @auth
                    <a href="{{ route('warga.pengajuan-surat.create') }}" class="inline-block mt-4 text-teal-600 hover:text-teal-700 font-semibold">
                        Ajukan Sekarang <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block mt-4 text-teal-600 hover:text-teal-700 font-semibold">
                        Login untuk Ajukan <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @endauth
            </div>
            
            <div class="service-card">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-comment-dots text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Pengaduan Masyarakat</h3>
                <p class="text-gray-600">Sampaikan aspirasi, keluhan, atau laporan kepada pemerintah desa dengan mudah.</p>
                @auth
                    <a href="{{ route('warga.pengaduan.create') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-700 font-semibold">
                        Buat Pengaduan <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-700 font-semibold">
                        Login untuk Mengadu <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @endauth
            </div>

        </div>
    </div>
</div>
    
    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-teal-600 to-blue-600 py-16">
        <div class="container-custom text-center">
            @guest
                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3 bg-white text-teal-600 font-bold rounded-full hover:bg-gray-100 transition-transform transform hover:scale-105 shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}" class="inline-flex items-center px-8 py-3 bg-white text-teal-600 font-bold rounded-full hover:bg-gray-100 transition-transform transform hover:scale-105 shadow-lg">
                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard Saya
                </a>
            @endguest
        </div>
    </div>
@endsection