@extends('layouts.warga')

@section('title', 'Pengajuan Surat Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pengajuan Surat Saya</h1>
            <p class="text-gray-600 text-sm mt-1">Daftar semua pengajuan surat yang telah Anda buat</p>
        </div>
        <a href="{{ route('warga.pengajuan-surat.create') }}" class="inline-flex items-center justify-center bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
            <i class="fas fa-plus mr-2"></i> Ajukan Baru
        </a>
    </div>
    
    <!-- Daftar Pengajuan -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6">
            @forelse($pengajuan as $item)
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-4 border-b last:border-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-2 mb-1">
                        <i class="fas fa-file-alt text-teal-600"></i>
                        <span class="font-medium text-gray-800 truncate">{{ $item->jenisSurat->nama_surat }}</span>
                    </div>
                    <p class="text-sm text-gray-500">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $item->tanggal_pengajuan->format('d F Y') }}
                    </p>
                    <p class="text-xs text-gray-400 font-mono mt-1">Kode: {{ $item->kode_pengajuan }}</p>
                </div>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center sm:justify-end gap-3">
                    <span class="inline-flex items-center justify-center px-3 py-1 text-xs rounded-full 
                        @if($item->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($item->status == 'diproses') bg-blue-100 text-blue-800
                        @elseif($item->status == 'selesai') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        @if($item->status == 'pending') Menunggu Verifikasi
                        @elseif($item->status == 'diproses') Sedang Diproses
                        @elseif($item->status == 'selesai') Selesai
                        @else Ditolak @endif
                    </span>
                    <a href="{{ route('warga.pengajuan-surat.show', $item) }}" class="inline-flex items-center text-teal-600 hover:text-teal-700">
                        <i class="fas fa-eye mr-2"></i> Detail
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <i class="fas fa-file-alt text-5xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">Belum ada pengajuan surat</p>
                <a href="{{ route('warga.pengajuan-surat.create') }}" class="inline-block mt-3 text-teal-600 hover:text-teal-700">
                    Ajukan surat pertama Anda
                </a>
            </div>
            @endforelse
        </div>
    </div>
    
    <div class="mt-4">
        {{ $pengajuan->links() }}
    </div>
</div>
@endsection