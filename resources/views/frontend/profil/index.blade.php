@extends('layouts.app')

@section('title', 'Profil Desa - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Profil Desa</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Profil Desa Pekuncen</h1>
                <p class="text-gray-600 max-w-2xl mx-auto">Mengenal lebih dalam tentang desa kami</p>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- Menu Profil -->
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-6">
                <a href="{{ route('profil.sejarah') }}" class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <i class="fas fa-history text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sejarah Desa</h3>
                    <p class="text-gray-600">Mengenal perjalanan panjang desa kami dari masa ke masa</p>
                </a>
                
                <a href="{{ route('profil.visi-misi') }}" class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <i class="fas fa-bullseye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Visi & Misi</h3>
                    <p class="text-gray-600">Visi dan misi pemerintah desa untuk masyarakat</p>
                </a>

                <a href="{{ route('profil.geografis') }}" class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <i class="fas fa-map-marked-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Kondisi Geografis</h3>
                    <p class="text-gray-600">Letak geografis dan karakteristik wilayah desa</p>
                </a>
                
                <a href="{{ route('profil.perangkat-desa') }}" class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Perangkat Desa</h3>
                    <p class="text-gray-600">Struktur organisasi pemerintah desa</p>
                </a>
            </div>
        </div>
    </div>
@endsection