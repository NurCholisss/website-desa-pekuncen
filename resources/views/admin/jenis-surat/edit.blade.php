@extends('layouts.admin')
@section('title', 'Edit Jenis Surat - Admin Panel')
@section('header-title', 'Edit Jenis Surat')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <form action="{{ route('admin.jenis-surat.update', $jenisSurat) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Surat</label>
                <input type="text" name="nama_surat" value="{{ old('nama_surat', $jenisSurat->nama_surat) }}" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                @error('nama_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" 
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('deskripsi', $jenisSurat->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            
        </div>
        
        <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
            <a href="{{ route('admin.jenis-surat.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                <i class="fas fa-save mr-2"></i> Update
            </button>
        </div>
    </form>
</div>

@push('scripts')
@endpush
@endsection