@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('header-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Berita -->
        <a href="{{ route('admin.berita.index') }}" class="bg-white rounded-lg shadow-sm hover:shadow-md transition cursor-pointer overflow-hidden">
            <div class="p-5">
                <div class="flex items-center justify-between h-full">
                    <div class="flex-1">
                        <p class="text-gray-500 text-sm font-medium">Total Berita</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBerita ?? 0 }}</p>
                    </div>
                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 ml-3">
                        <i class="fas fa-newspaper text-blue-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </a>
        
        <!-- Total Galeri -->
        <a href="{{ route('admin.galeri.index') }}" class="bg-white rounded-lg shadow-sm hover:shadow-md transition cursor-pointer overflow-hidden">
            <div class="p-5">
                <div class="flex items-center justify-between h-full">
                    <div class="flex-1">
                        <p class="text-gray-500 text-sm font-medium">Total Galeri</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalGaleri ?? 0 }}</p>
                    </div>
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 ml-3">
                        <i class="fas fa-images text-green-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </a>
        
        <!-- Total UMKM -->
        <a href="{{ route('admin.umkm.index') }}" class="bg-white rounded-lg shadow-sm hover:shadow-md transition cursor-pointer overflow-hidden">
            <div class="p-5">
                <div class="flex items-center justify-between h-full">
                    <div class="flex-1">
                        <p class="text-gray-500 text-sm font-medium">Total UMKM</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUmkm ?? 0 }}</p>
                    </div>
                    <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0 ml-3">
                        <i class="fas fa-store text-amber-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </a>
        
        <!-- Total Pengajuan Surat -->
        <a href="{{ route('admin.pengajuan-surat.index') }}" class="bg-white rounded-lg shadow-sm hover:shadow-md transition cursor-pointer overflow-hidden">
            <div class="p-5">
                <div class="flex items-center justify-between h-full">
                    <div class="flex-1">
                        <p class="text-gray-500 text-sm font-medium">Total Pengajuan</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalPengajuan ?? 0 }}</p>
                    </div>
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 ml-3">
                        <i class="fas fa-file-alt text-indigo-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </a>
        
        <!-- Total Pengaduan -->
        <a href="{{ route('admin.pengaduan.index') }}" class="bg-white rounded-lg shadow-sm hover:shadow-md transition cursor-pointer overflow-hidden">
            <div class="p-5">
                <div class="flex items-center justify-between h-full">
                    <div class="flex-1">
                        <p class="text-gray-500 text-sm font-medium">Total Pengaduan</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalPengaduan ?? 0 }}</p>
                    </div>
                    <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 ml-3">
                        <i class="fas fa-comments text-red-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pengajuan Terbaru -->
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b">
                <h3 class="font-semibold text-gray-800">Pengajuan Surat Terbaru</h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @forelse($pengajuanTerbaru ?? [] as $item)
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-800">{{ $item->jenisSurat->nama_surat }}</p>
                                <p class="text-sm text-gray-500">{{ $item->user->name }}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $item->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $item->status == 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $item->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                                <a href="{{ route('admin.pengajuan-surat.show', $item) }}" class="text-teal-600 hover:text-teal-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada pengajuan</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Pengaduan Terbaru -->
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b">
                <h3 class="font-semibold text-gray-800">Pengaduan Terbaru</h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @forelse($pengaduanTerbaru ?? [] as $item)
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-800">{{ $item->judul }}</p>
                                <p class="text-sm text-gray-500">{{ $item->user->name }}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $item->status == 'dikirim' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $item->status == 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $item->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                                <a href="{{ route('admin.pengaduan.show', $item) }}" class="text-teal-600 hover:text-teal-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada pengaduan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection