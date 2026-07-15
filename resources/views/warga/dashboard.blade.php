@extends('layouts.warga')

@section('title', 'Dashboard - Warga')

@section('content')
<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-teal-600 to-blue-600 rounded-xl p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold mb-2">Halo, {{ Auth::user()->name }}!</h1>
            <p class="text-teal-100">Selamat datang di layanan online Desa Pekuncen. Silakan gunakan layanan yang tersedia.</p>
        </div>
        <div class="hidden md:block">
            <i class="fas fa-hand-peace text-6xl opacity-50"></i>
        </div>
    </div>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <a href="{{ route('warga.pengajuan-surat.index') }}" class="bg-white rounded-xl shadow-sm p-6 card-hover hover:shadow-lg transition cursor-pointer">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Pengajuan Surat</p>
                <p class="text-3xl font-bold text-teal-600">{{ $totalPengajuan ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center">
                <i class="fas fa-file-alt text-teal-600 text-xl"></i>
            </div>
        </div>
    </a>
    
    <a href="{{ route('warga.pengaduan.index') }}" class="bg-white rounded-xl shadow-sm p-6 card-hover hover:shadow-lg transition cursor-pointer">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Pengaduan</p>
                <p class="text-3xl font-bold text-purple-600">{{ $totalPengaduan ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-comments text-purple-600 text-xl"></i>
            </div>
        </div>
    </a>
</div>

<!-- Layanan Cepat -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 text-center card-hover">
        <div class="w-20 h-20 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-file-alt text-teal-600 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold mb-2">Ajukan Surat Online</h3>
        <p class="text-gray-600 text-sm mb-4">Ajukan berbagai jenis surat menyurat tanpa harus ke kantor desa</p>
        <a href="{{ route('warga.pengajuan-surat.create') }}" class="inline-block px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
            Buat Pengajuan
        </a>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 text-center card-hover">
        <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-comment-dots text-purple-600 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold mb-2">Sampaikan Pengaduan</h3>
        <p class="text-gray-600 text-sm mb-4">Sampaikan aspirasi, keluhan, atau laporan kepada pemerintah desa</p>
        <a href="{{ route('warga.pengaduan.create') }}" class="inline-block px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
            Buat Pengaduan
        </a>
    </div>
</div>

<!-- Pengajuan Terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Pengajuan Surat Terbaru</h3>
        </div>
        <div class="p-6">
            @forelse($pengajuanTerbaru ?? [] as $item)
            <div class="flex items-center justify-between py-3 border-b last:border-0">
                <div class="flex-1">
                    <p class="font-medium text-gray-800">{{ $item->jenisSurat->nama_surat }}</p>
                    <p class="text-sm text-gray-500">{{ $item->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 text-xs rounded-full 
                        @if($item->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($item->status == 'diproses') bg-blue-100 text-blue-800
                        @elseif($item->status == 'selesai') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($item->status) }}
                    </span>
                    <a href="{{ route('warga.pengajuan-surat.show', $item) }}" class="text-teal-600 hover:text-teal-700">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-file-alt text-4xl text-gray-300 mb-2"></i>
                <p class="text-gray-500">Belum ada pengajuan surat</p>
                <a href="{{ route('warga.pengajuan-surat.create') }}" class="inline-block mt-2 text-teal-600 hover:text-teal-700">Ajukan sekarang</a>
            </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Pengaduan Terbaru</h3>
        </div>
        <div class="p-6">
            @forelse($pengaduanTerbaru ?? [] as $item)
            <div class="flex items-center justify-between py-3 border-b last:border-0">
                <div class="flex-1">
                    <p class="font-medium text-gray-800">{{ $item->judul }}</p>
                    <p class="text-sm text-gray-500">{{ $item->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 text-xs rounded-full 
                        @if($item->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($item->status == 'diproses') bg-blue-100 text-blue-800
                        @elseif($item->status == 'selesai') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($item->status) }}
                    </span>
                    <a href="{{ route('warga.pengaduan.show', $item) }}" class="text-purple-600 hover:text-purple-700">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-comments text-4xl text-gray-300 mb-2"></i>
                <p class="text-gray-500">Belum ada pengaduan</p>
                <a href="{{ route('warga.pengaduan.create') }}" class="inline-block mt-2 text-purple-600 hover:text-purple-700">Laporkan sekarang</a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection