@extends('layouts.admin')
@section('title', 'Tambah Dokumen APBDes - Admin Panel')
@section('header-title', 'Tambah Dokumen APBDes')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <form action="{{ route('admin.anggaran.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">File Excel (.xlsx, .xls)</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls" class="w-full" required>
                    @error('file_excel') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border rounded px-3 py-2">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="p-6 border-t bg-gray-50 flex justify-between items-center">
                <a href="{{ route('admin.anggaran.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-100">Kembali</a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Upload File</button>
            </div>
        </form>
    </div>
</div>
@endsection