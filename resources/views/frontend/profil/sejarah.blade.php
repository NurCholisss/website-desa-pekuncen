@extends('layouts.app')

@section('title', 'Sejarah Desa - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('profil-desa') }}" class="hover:text-teal-600 transition">Profil Desa</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Sejarah Desa</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Sejarah Desa Pekuncen</h1>
                <p class="text-gray-600 max-w-2xl mx-auto">Mengenal perjalanan panjang desa kami dari masa ke masa</p>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- Content -->
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                    <div class="flex items-center mb-8">
                        <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-history text-white text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Asal-usul Nama Pekuncen</h2>
                            <p class="text-gray-500">Kisah di balik nama desa kami</p>
                        </div>
                    </div>
                    
                    <div class="prose max-w-none text-gray-700 leading-relaxed space-y-6">
                        <p class="text-lg">
                            Nama "Pekuncen" berasal dari kata "Kuncen" yang berarti juru kunci atau penjaga. Konon, dahulu kala terdapat seorang kuncir atau juru kunci yang menjaga area pertanian dan keamanan desa.
                        </p>
                        <p>
                            Pada masa kolonial Belanda, wilayah ini merupakan bagian dari wilayah Swapraja Banyumas yang memiliki otonomi tinggi dalam mengatur pemerintahan lokal.
                        </p>
                        <p>
                            Seiring perkembangan zaman, Desa Pekuncen berkembang menjadi desa yang maju dengan tetap mempertahankan nilai-nilai budaya dan kearifan lokal. Hingga kini, Desa Pekuncen terus berbenah untuk memberikan pelayanan terbaik bagi masyarakat.
                        </p>
                        
                        <div class="bg-teal-50 border-l-4 border-teal-500 p-6 rounded-r-lg mt-8">
                            <h3 class="font-bold text-teal-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Fakta Sejarah</h3>
                            <ul class="list-disc list-inside text-gray-700 space-y-2">
                                <li>Desa Pekuncen berdiri sejak era kolonial Belanda</li>
                                <li>Nama berasal dari "Kuncen" (juru kunci/penjaga)</li>
                                <li>Terletak di Kecamatan Pekuncen, Kabupaten Banyumas</li>
                                <li>Masih mempertahankan nilai-nilai gotong royong hingga kini</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Back Button -->
                    <div class="mt-8 pt-8 border-t">
                        <a href="{{ route('profil-desa') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold transition">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Halaman Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection