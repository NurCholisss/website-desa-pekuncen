@extends('layouts.app')

@section('title', 'Layanan - Desa Pekuncen')

@section('content')
    <div class="bg-gradient-to-b from-gray-50 to-white min-h-screen py-16">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Layanan</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-3">Layanan Online</h1>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto mb-12">
                <!-- Pengajuan Surat -->
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-teal-600 to-teal-500 p-8 text-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <i class="fas fa-file-alt absolute text-white text-8xl -right-4 -top-4"></i>
                        </div>
                        <div class="w-24 h-24 bg-white/20 rounded-2xl flex items-center justify-center mx-auto relative z-10 shadow-lg">
                            <i class="fas fa-file-alt text-white text-5xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Pengajuan Surat Online</h3>
                        <p class="text-gray-600 text-sm mb-6">Ajukan berbagai jenis surat menyurat dengan mudah</p>
                        <div class="space-y-3 mb-8 bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-teal-500 mr-3 w-5"></i><span>Surat Keterangan Domisili</span></div>
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-teal-500 mr-3 w-5"></i><span>Surat Keterangan Usaha</span></div>
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-teal-500 mr-3 w-5"></i><span>Surat Keterangan Tidak Mampu</span></div>
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-teal-500 mr-3 w-5"></i><span>Dan jenis surat lainnya</span></div>
                        </div>
                        @auth
                            <a href="{{ route('warga.pengajuan-surat.create') }}" class="block w-full px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold rounded-xl hover:from-teal-700 hover:to-teal-800 transition-all duration-300 shadow-md text-center">
                                <i class="fas fa-arrow-right mr-2"></i> Ajukan Surat
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold rounded-xl hover:from-teal-700 hover:to-teal-800 transition-all duration-300 shadow-md text-center">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login untuk Ajukan Surat
                            </a>
                        @endauth
                    </div>
                </div>
                
                <!-- Pengaduan -->
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-8 text-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <i class="fas fa-comment-dots absolute text-white text-8xl -right-4 -top-4"></i>
                        </div>
                        <div class="w-24 h-24 bg-white/20 rounded-2xl flex items-center justify-center mx-auto relative z-10 shadow-lg">
                            <i class="fas fa-comment-dots text-white text-5xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Pengaduan Masyarakat</h3>
                        <p class="text-gray-600 text-sm mb-6">Sampaikan aspirasi, keluhan, atau laporan Anda</p>
                        <div class="space-y-3 mb-8 bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-blue-500 mr-3 w-5"></i><span>Saran dan Masukan</span></div>
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-blue-500 mr-3 w-5"></i><span>Pengaduan Layanan</span></div>
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-blue-500 mr-3 w-5"></i><span>Laporan Kerusakan Infrastruktur</span></div>
                            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-check-circle text-blue-500 mr-3 w-5"></i><span>Aspirasi Pembangunan Desa</span></div>
                        </div>
                        @auth
                            <a href="{{ route('warga.pengaduan.create') }}" class="block w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md text-center">
                                <i class="fas fa-arrow-right mr-2"></i> Buat Pengaduan
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md text-center">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login untuk Kirim Pengaduan
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            
            <!-- Alert untuk guest -->
            @guest
                <div class="mt-16 max-w-2xl mx-auto">
                    <div class="bg-gradient-to-r from-yellow-50 to-amber-50 border-l-4 border-yellow-400 rounded-xl p-6 shadow-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-lightbulb text-yellow-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-yellow-900 mb-1">Akses Layanan Terbatas</h3>
                                <p class="text-yellow-800 text-sm">Untuk menggunakan layanan ini, Anda perlu login atau membuat akun terlebih dahulu. Proses pendaftaran hanya memerlukan beberapa data dasar.</p>
                                <div class="mt-4">
                                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors duration-300">
                                        <i class="fas fa-sign-in-alt mr-2"></i> Login Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endguest
            
        </div>
    </div>
@endsection