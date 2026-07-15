@extends('layouts.app')

@section('title', $umkm->nama . ' - UMKM Desa')

@section('content')
    <div class="bg-gray-100 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <nav class="text-sm text-gray-600 mb-6">
                <a href="{{ route('home') }}" class="hover:text-teal-600">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('umkm.index') }}" class="hover:text-teal-600">UMKM</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">{{ Str::limit($umkm->nama, 50) }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        @if($umkm->thumbnail)
                            <img src="{{ Storage::url($umkm->thumbnail) }}" alt="{{ $umkm->nama }}" class="w-full h-96 object-cover">
                        @endif
                        <div class="p-8">
                            <div class="flex flex-wrap gap-3 items-center mb-6">
                                <span class="px-4 py-2 rounded-full bg-teal-600 text-white text-sm font-semibold">UMKM</span>
                                <span class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-sm">{{ ucfirst($umkm->status) }}</span>
                            </div>

                            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $umkm->nama }}</h1>
                            <div class="flex flex-wrap gap-4 items-center text-sm text-gray-500 mb-6 pb-4 border-b">
                                <span class="flex items-center gap-2"><i class="fas fa-map-marker-alt"></i>{{ $umkm->alamat ?? 'Alamat belum tersedia' }}</span>
                                <span class="flex items-center gap-2"><i class="fas fa-phone-alt"></i>{{ $umkm->kontak ?? 'Kontak belum tersedia' }}</span>
                            </div>

                            <div class="prose max-w-none text-gray-700 leading-relaxed">
                                {!! nl2br(e($umkm->deskripsi)) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                        <h3 class="text-xl font-semibold mb-4 pb-2 border-b">UMKM Lainnya</h3>
                        <div class="space-y-4">
                            @forelse($umkmTerbaru as $item)
                                <a href="{{ route('umkm.show', $item->slug) }}" class="block group">
                                    <div class="flex items-start gap-3">
                                        @if($item->thumbnail)
                                            <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->nama }}" class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-gradient-to-r from-teal-400 to-blue-500 rounded-lg flex items-center justify-center text-white">
                                                <i class="fas fa-store text-xl"></i>
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600 transition line-clamp-2">{{ $item->nama }}</h4>
                                            <p class="text-xs text-gray-500 mt-1">{{ Str::limit($item->deskripsi, 80) }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="text-gray-500">Belum ada UMKM lainnya.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
