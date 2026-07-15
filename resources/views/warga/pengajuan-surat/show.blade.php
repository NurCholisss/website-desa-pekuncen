@extends('layouts.warga')

@section('title', 'Detail Pengajuan Surat')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Status Timeline -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Status Pengajuan</h3>
        <div class="relative">
            <div class="flex items-center justify-between">
                <div class="text-center flex-1">
                    <div class="w-10 h-10 rounded-full mx-auto mb-2 flex items-center justify-center 
                        {{ $pengajuanSurat->status != 'pending' ? 'bg-green-600' : 'bg-gray-300' }}">
                        <i class="fas fa-check text-white text-sm"></i>
                    </div>
                    <p class="text-sm font-medium">Pengajuan Dikirim</p>
                    <p class="text-xs text-gray-500">{{ $pengajuanSurat->created_at->format('d/m/Y') }}</p>
                </div>
                <div class="flex-1 h-1 {{ $pengajuanSurat->status != 'pending' ? 'bg-green-600' : 'bg-gray-300' }}"></div>
                <div class="text-center flex-1">
                    <div class="w-10 h-10 rounded-full mx-auto mb-2 flex items-center justify-center 
                        {{ $pengajuanSurat->status == 'diproses' || $pengajuanSurat->status == 'selesai' ? 'bg-blue-600' : 'bg-gray-300' }}">
                        <i class="fas fa-spinner text-white text-sm"></i>
                    </div>
                    <p class="text-sm font-medium">Diproses</p>
                    <p class="text-xs text-gray-500">{{ $pengajuanSurat->updated_at->format('d/m/Y') }}</p>
                </div>
                <div class="flex-1 h-1 {{ $pengajuanSurat->status == 'selesai' ? 'bg-green-600' : 'bg-gray-300' }}"></div>
                <div class="text-center flex-1">
                    <div class="w-10 h-10 rounded-full mx-auto mb-2 flex items-center justify-center 
                        {{ $pengajuanSurat->status == 'selesai' ? 'bg-green-600' : 'bg-gray-300' }}">
                        <i class="fas fa-flag-checkered text-white text-sm"></i>
                    </div>
                    <p class="text-sm font-medium">Selesai</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Informasi Pengajuan -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Informasi Pengajuan</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Kode Pengajuan</p>
                    <p class="font-mono text-sm">{{ $pengajuanSurat->kode_pengajuan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jenis Surat</p>
                    <p class="font-medium">{{ $pengajuanSurat->jenisSurat->nama_surat }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pengajuan</p>
                    <p class="font-medium">{{ $pengajuanSurat->tanggal_pengajuan->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="inline-block px-3 py-1 text-xs rounded-full 
                        @if($pengajuanSurat->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($pengajuanSurat->status == 'diproses') bg-blue-100 text-blue-800
                        @elseif($pengajuanSurat->status == 'selesai') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        @if($pengajuanSurat->status == 'pending') Menunggu Verifikasi
                        @elseif($pengajuanSurat->status == 'diproses') Sedang Diproses
                        @elseif($pengajuanSurat->status == 'selesai') Selesai
                        @else Ditolak @endif
                    </span>
                </div>
            </div>
            
            @if($pengajuanSurat->catatan_admin)
            <div class="mt-4 p-3 bg-yellow-50 rounded-lg">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-info-circle mr-1"></i> 
                    <strong>Catatan Admin:</strong> {{ $pengajuanSurat->catatan_admin }}
                </p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Dokumen yang Diupload -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Dokumen Persyaratan</h3>
        </div>
        <div class="p-6">
            @forelse($pengajuanSurat->files as $file)
            <div class="flex items-center justify-between py-2 border-b last:border-0">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                    <span class="text-gray-700">{{ $file->nama_file }}</span>
                </div>
                <a href="{{ Storage::url($file->path_file) }}" target="_blank" class="text-teal-600 hover:text-teal-700 text-sm">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">Tidak ada file</p>
            @endforelse
        </div>
    </div>
    
    <div class="text-center">
        <a href="{{ route('warga.pengajuan-surat.index') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke daftar pengajuan
        </a>
    </div>
</div>
@endsection