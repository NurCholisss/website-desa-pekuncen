@extends('layouts.admin')
@section('title', 'Verifikasi Pengajuan - Admin Panel')
@section('header-title', 'Verifikasi Pengajuan Surat')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Form Verifikasi Pengajuan</h3>
        </div>
        
        <form action="{{ route('admin.pengajuan-surat.verifikasi', $pengajuanSurat) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-6">
                <!-- Informasi Pengajuan -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-800 mb-3">Informasi Pengajuan</h4>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-gray-500">Kode Pengajuan:</span>
                            <span class="font-mono ml-2">{{ $pengajuanSurat->kode_pengajuan }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Pemohon:</span>
                            <span class="ml-2">{{ $pengajuanSurat->user->name }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Jenis Surat:</span>
                            <span class="ml-2">{{ $pengajuanSurat->jenisSurat->nama_surat }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Tanggal Pengajuan:</span>
                            <span class="ml-2">{{ $pengajuanSurat->tanggal_pengajuan->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Status Verifikasi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Verifikasi</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                        <option value="diproses" {{ $pengajuanSurat->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $pengajuanSurat->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ $pengajuanSurat->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                
                <!-- Catatan Admin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                    <textarea name="catatan_admin" rows="4" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" 
                              placeholder="Berikan catatan untuk pemohon (misalnya: syarat kurang lengkap, dll)">{{ old('catatan_admin', $pengajuanSurat->catatan_admin) }}</textarea>
                </div>
                
                <!-- Informasi Tambahan -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <i class="fas fa-info-circle text-yellow-400 mr-3"></i>
                        <div class="text-sm text-yellow-700">
                            <p class="font-semibold">Perhatian:</p>
                            <p>Verifikasi akan mengubah status pengajuan dan pemberitahuan akan dikirim ke pemohon.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('admin.pengajuan-surat.show', $pengajuanSurat) }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Kembali
                </a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    <i class="fas fa-check-circle mr-2"></i> Verifikasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection