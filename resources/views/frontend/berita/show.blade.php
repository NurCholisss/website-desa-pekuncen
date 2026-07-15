@extends('layouts.app')

@section('title', $berita->judul . ' - Desa Pekuncen')

@section('content')
    <div class="bg-gray-100 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <nav class="text-sm text-gray-600 mb-6">
                <a href="{{ route('home') }}" class="hover:text-teal-600">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('berita.index') }}" class="hover:text-teal-600">Berita</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">{{ Str::limit($berita->judul, 50) }}</span>
            </nav>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        @if($berita->thumbnail)
                            <img src="{{ Storage::url($berita->thumbnail) }}" alt="{{ $berita->judul }}" class="w-full h-96 object-cover">
                        @endif
                        <div class="p-8">
                            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $berita->judul }}</h1>
                            
                            <div class="flex items-center text-sm text-gray-500 mb-6 pb-4 border-b">
                                <i class="far fa-calendar-alt mr-2"></i>
                                <span>{{ \Carbon\Carbon::parse($berita->published_at)->format('d F Y') }}</span>
                                <span class="mx-2">•</span>
                                <i class="far fa-user mr-2"></i>
                                <span>{{ $berita->user->name }}</span>
                            </div>
                            
                            <div class="prose max-w-none text-gray-700 leading-relaxed">
                                {!! $berita->konten !!}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                        <h3 class="text-xl font-semibold mb-4 pb-2 border-b">Berita Terbaru</h3>
                        <div class="space-y-4">
                            @forelse($beritaTerbaru ?? [] as $item)
                                <a href="{{ route('berita.show', $item->slug) }}" class="block group">
                                    <div class="flex items-start space-x-3">
                                        @if($item->thumbnail)
                                            <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->judul }}" class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-gradient-to-r from-teal-400 to-blue-500 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-newspaper text-white text-xl"></i>
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600 transition line-clamp-2">{{ $item->judul }}</h4>
                                            <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="text-gray-500 text-center">Belum ada berita terbaru</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection