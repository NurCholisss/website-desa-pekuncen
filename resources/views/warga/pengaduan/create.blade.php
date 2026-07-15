@extends('layouts.warga')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h2 class="text-xl font-semibold text-gray-800">Form Pengaduan Masyarakat</h2>
            <p class="text-sm text-gray-500 mt-1">Sampaikan aspirasi, keluhan, atau laporan Anda</p>
        </div>
        
        <form action="{{ route('warga.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pengaduan *</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" 
                           placeholder="Contoh: Jalan rusak di RT 03 RW 02" required>
                    @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Isi Pengaduan *</label>
                    <textarea name="isi" rows="6" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" 
                              placeholder="Jelaskan secara detail tentang pengaduan Anda..." required>{{ old('isi') }}</textarea>
                    @error('isi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="bg-blue-50 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                        <div class="text-sm text-blue-800">
                            <p class="font-semibold">Informasi:</p>
                            <p>Pengaduan Anda akan segera diproses oleh perangkat desa. Harap isi dengan data yang benar dan lengkap.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bukti (Foto/Video) <span class="text-xs text-gray-500">(max 5 file)</span></label>
                    <input type="file" name="media[]" multiple accept="image/*,video/*" class="w-full" />
                    @error('media.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('warga.pengaduan.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Pengaduan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection