@extends('layouts.app')

@section('title', 'Layanan - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Layanan</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Layanan Online</h1>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Pengajuan Surat -->
                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300">
                    <div class="bg-gradient-to-r from-teal-600 to-teal-500 p-6 text-center">
                        <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto">
                            <i class="fas fa-file-alt text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8 text-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Pengajuan Surat Online</h3>
                        <p class="text-gray-600 mb-6">Ajukan berbagai jenis surat menyurat secara online.</p>
                        <div class="space-y-2 text-left mb-6">
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-teal-500 mr-2 w-4"></i>Surat Keterangan Domisili</div>
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-teal-500 mr-2 w-4"></i>Surat Keterangan Usaha</div>
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-teal-500 mr-2 w-4"></i>Surat Keterangan Tidak Mampu</div>
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-teal-500 mr-2 w-4"></i>Dan jenis surat lainnya</div>
                        </div>
                        @auth
                            <a href="{{ route('warga.pengajuan-surat.create') }}" class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold rounded-xl hover:from-teal-700 hover:to-teal-800 transition-all duration-300 shadow-md">
                                Ajukan Surat
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold rounded-xl hover:from-teal-700 hover:to-teal-800 transition-all duration-300 shadow-md">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login untuk Ajukan Surat
                            </a>
                        @endauth
                    </div>
                </div>
                
                <!-- Pengaduan -->
                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-6 text-center">
                        <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto">
                            <i class="fas fa-comment-dots text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8 text-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Pengaduan Masyarakat</h3>
                        <p class="text-gray-600 mb-6">Sampaikan aspirasi, keluhan, atau laporan.</p>
                        <div class="space-y-2 text-left mb-6">
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-blue-500 mr-2 w-4"></i>Saran dan Masukan</div>
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-blue-500 mr-2 w-4"></i>Pengaduan Layanan</div>
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-blue-500 mr-2 w-4"></i>Laporan Kerusakan Infrastruktur</div>
                            <div class="flex items-center text-sm text-gray-600"><i class="fas fa-check-circle text-blue-500 mr-2 w-4"></i>Aspirasi Pembangunan Desa</div>
                        </div>
                        @auth
                            <a href="{{ route('warga.pengaduan.create') }}" class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md">
                                Buat Pengaduan
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login untuk Kirim Pengaduan
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            
            <!-- Alert untuk guest -->
            @guest
                <div class="mb-8 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-4 max-w-2xl mx-auto">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-yellow-600 text-xl mr-3"></i>
                        <div>
                            <p class="text-yellow-800">Anda belum login. Silakan login atau daftar terlebih dahulu untuk menggunakan layanan.</p>
                        </div>
                    </div>
                </div>
            @endguest
            
        </div>
    </div>
@endsection