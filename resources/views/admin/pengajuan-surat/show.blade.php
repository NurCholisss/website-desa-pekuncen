@extends('layouts.admin')
@section('title', 'Detail Pengajuan - Admin Panel')
@section('header-title', 'Detail Pengajuan Surat')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Informasi Pengajuan</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Kode Pengajuan</p>
                    <p class="font-medium">{{ $pengajuanSurat->kode_pengajuan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $pengajuanSurat->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $pengajuanSurat->status == 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $pengajuanSurat->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ ucfirst($pengajuanSurat->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pemohon</p>
                    <p class="font-medium">{{ $pengajuanSurat->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jenis Surat</p>
                    <p class="font-medium">{{ $pengajuanSurat->jenisSurat->nama_surat }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pengajuan</p>
                    <p class="font-medium">{{ $pengajuanSurat->tanggal_pengajuan->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm" x-data="{ previewUrl: null, previewType: null }">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Dokumen Persyaratan</h3>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                @forelse($pengajuanSurat->files as $file)
                @php
                    $extension = strtolower(pathinfo($file->path_file, PATHINFO_EXTENSION));
                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
                    $isPdf = $extension === 'pdf';
                @endphp
                <div class="flex flex-col md:flex-row md:items-center md:justify-between p-3 bg-gray-50 rounded-lg gap-3">
                    <div class="flex items-center space-x-3">
                        <i class="fas {{ $isPdf ? 'fa-file-pdf text-red-500' : ($isImage ? 'fa-file-image text-blue-500' : 'fa-file text-gray-500') }} text-2xl"></i>
                        <span class="break-all">{{ $file->nama_file }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                @click="previewUrl = '{{ Storage::url($file->path_file) }}'; previewType = '{{ $isImage ? 'image' : ($isPdf ? 'pdf' : 'other') }}'"
                                class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-100 transition">
                            <i class="fas fa-eye mr-2"></i>Lihat
                        </button>
                        <a href="{{ Storage::url($file->path_file) }}" target="_blank" download class="px-3 py-2 bg-teal-600 text-white rounded-lg text-sm hover:bg-teal-700 transition">
                            <i class="fas fa-download mr-2"></i>Download
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center">Tidak ada file</p>
                @endforelse
            </div>
        </div>

        <div x-show="previewUrl" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl w-full max-w-5xl shadow-xl overflow-hidden">
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold">Preview Dokumen</h4>
                    <button type="button" @click="previewUrl = null; previewType = null" class="text-gray-500 hover:text-gray-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4">
                    <template x-if="previewType === 'image'">
                        <img :src="previewUrl" alt="Preview Image" class="w-full h-auto rounded-lg object-contain" />
                    </template>
                    <template x-if="previewType === 'pdf'">
                        <iframe :src="previewUrl" class="w-full h-[75vh] rounded-lg" frameborder="0"></iframe>
                    </template>
                    <template x-if="previewType === 'other'">
                        <div class="text-center py-20 text-gray-600">
                            <p>Preview tidak tersedia untuk tipe file ini.</p>
                            <p class="text-sm mt-2">Silakan download file untuk melihatnya secara lokal.</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Verifikasi Pengajuan</h3>
        </div>
        <form action="{{ route('admin.pengajuan-surat.verifikasi', $pengajuanSurat) }}" method="POST">
            @csrf @method('PUT')
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Verifikasi</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="diproses" {{ $pengajuanSurat->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $pengajuanSurat->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ $pengajuanSurat->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                    <textarea name="catatan_admin" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ $pengajuanSurat->catatan_admin }}</textarea>
                </div>
            </div>
            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('admin.pengajuan-surat.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100">Kembali</a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan Verifikasi</button>
            </div>
        </form>
    </div>
</div>
@endsection