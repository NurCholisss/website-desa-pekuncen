@extends('layouts.admin')

@section('title', 'Edit Perangkat Desa - Admin Panel')
@section('header-title', 'Edit Perangkat Desa')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h2 class="text-xl font-semibold text-gray-800">Edit Perangkat Desa</h2>
            <p class="text-sm text-gray-600 mt-1">Update data perangkat desa</p>
        </div>

        <form action="{{ route('admin.perangkat-desa.update', $perangkatDesa) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama *</label>
                    <input type="text" name="nama" value="{{ old('nama', $perangkatDesa->nama) }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                           placeholder="Masukkan nama perangkat desa" required>
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan *</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $perangkatDesa->jabatan) }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                           placeholder="Contoh: Kepala Desa, Sekretaris Desa, Kasi Pemerintahan" required>
                    @error('jabatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriOptions as $key => $label)
                        <option value="{{ $key }}" {{ old('kategori', $perangkatDesa->kategori) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontak (Nomor HP)</label>
                    <input type="text" name="kontak" value="{{ old('kontak', $perangkatDesa->kontak) }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                           placeholder="Contoh: 081234567890">
                    @error('kontak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan (untuk display)</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $perangkatDesa->urutan) }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                           placeholder="Urutan" min="0">
                    @error('urutan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('admin.perangkat-desa.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
