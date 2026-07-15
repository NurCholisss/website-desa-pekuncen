@extends('layouts.app')

@section('title', 'Visi & Misi Desa - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('profil-desa') }}" class="hover:text-teal-600 transition">Profil Desa</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Visi & Misi</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Visi & Misi Desa</h1>
                <p class="text-gray-600 max-w-2xl mx-auto"> arah pembangunan desa untuk masa depan yang lebih baik</p>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- Content -->
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                    <!-- Visi -->
                    <div class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-eye text-white text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Visi</h2>
                                <p class="text-gray-500">Cita-cita utama desa kami</p>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-8 text-white">
                            <p class="text-xl md:text-2xl font-semibold text-center italic">{{ $visiMisi->visi ?? 'Visi belum ditetapkan oleh admin.' }}</p>
                        </div>
                    </div>
                    
                    <!-- Misi -->
                    <div>
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-bullseye text-white text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Misi</h2>
                                <p class="text-gray-500">Langkah strategis untuk mencapai visi</p>
                            </div>
                        </div>
                        @php
                            $misiData = $visiMisi->misi ?? '[]';
                            // Try to decode as JSON first, otherwise split by newlines
                            $decoded = json_decode($misiData);
                            if (is_array($decoded)) {
                                $misiItems = collect($decoded);
                            } else {
                                $misiItems = collect(explode("\n", $misiData))
                                    ->map(fn($item) => trim($item))
                                    ->filter()
                                    ->values();
                            }
                        @endphp

                        @if($misiItems->isEmpty())
                            <div class="p-6 bg-gray-50 rounded-2xl text-center text-gray-500">
                                Belum ada misi yang ditetapkan oleh admin.
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($misiItems as $index => $misi)
                                    <div class="flex items-start p-4 bg-gray-50 rounded-xl hover:bg-teal-50 transition">
                                        <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center mt-1 mr-4 flex-shrink-0">
                                            <span class="text-white font-bold">{{ $index + 1 }}</span>
                                        </div>
                                        <div>
                                            <p class="text-gray-700">{{ $misi }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                    <!-- Back Button -->
                    <div class="mt-12 pt-8 border-t">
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