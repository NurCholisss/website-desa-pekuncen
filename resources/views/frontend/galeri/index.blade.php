@extends('layouts.app')

@section('title', 'Galeri Program Desa - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Galeri Program</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Galeri Program & Kegiatan</h1>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- Galeri Grid -->
            @if($galeri->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($galeri as $item)
                        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <!-- Image -->
                            @if($item->thumbnail)
                                <div class="h-48 overflow-hidden relative bg-gray-100">
                                    <img src="{{ Storage::url($item->thumbnail) }}" 
                                         alt="{{ $item->judul }}" 
                                         class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500">
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-teal-500 to-blue-600 flex items-center justify-center relative">
                                    <i class="fas fa-images text-white text-5xl opacity-50"></i>
                                </div>
                            @endif
                            
                            <!-- Content -->
                            <div class="p-6">
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <i class="fas fa-calendar-alt mr-2 text-teal-600"></i>
                                    <span>{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</span>
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-user mr-2 text-teal-600"></i>
                                    <span>{{ $item->user->name ?? 'Admin' }}</span>
                                </div>
                                
                                <h2 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 hover:text-teal-600 transition">
                                    <a href="{{ route('galeri.show', $item->slug) }}">
                                        {{ $item->judul }}
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    {{ substr(strip_tags($item->deskripsi), 0, 120) }}{{ strlen(strip_tags($item->deskripsi)) > 120 ? '...' : '' }}
                                </p>
                                
                                <a href="{{ route('galeri.show', $item->slug) }}" 
                                   class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition">
                                    Baca Selengkapnya
                                    <i class="fas fa-arrow-right ml-2 text-sm"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-12">
                    {{ $galeri->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-xl">
                    <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Galeri Program</h3>
                    <p class="text-gray-500">Galeri program akan ditampilkan di sini segera.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
