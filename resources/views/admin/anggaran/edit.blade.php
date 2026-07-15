@extends('layouts.admin')
@section('title', 'Edit Dokumen APBDes - Admin Panel')
@section('header-title', 'Edit Dokumen APBDes')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <form action="{{ route('admin.anggaran.update', $anggaran) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ganti File Excel (opsional)</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls" class="w-full">
                    <p class="text-xs text-gray-500 mt-1">File saat ini: {{ basename($anggaran->file_excel) }}</p>
                    @error('file_excel') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border rounded px-3 py-2">{{ old('keterangan', $anggaran->keterangan) }}</textarea>
                    @error('keterangan') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('admin.anggaran.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">Batal</a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection