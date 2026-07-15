@extends('layouts.admin')

@section('title', 'Profil Desa - Visi & Misi')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-lg p-6 md:p-8">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Edit Visi & Misi Desa</h1>
                <p class="text-gray-500 mt-2">Perbarui teks visi dan misi yang tampil di halaman publik tanpa menyentuh kode.</p>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.visi-misi.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="visi" class="block text-sm font-medium text-gray-700">Visi Desa</label>
                        <textarea id="visi" name="visi" rows="4" required class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">{{ old('visi', $visiMisi->visi) }}</textarea>
                        @error('visi')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="misi" class="block text-sm font-medium text-gray-700">Misi Desa</label>
                        <p class="text-sm text-gray-500">Tuliskan setiap misi pada baris baru.</p>
                        <textarea id="misi" name="misi" rows="8" required class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">{{ old('misi', $visiMisi->misi) }}</textarea>
                        @error('misi')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-teal-600 px-6 py-3 text-white shadow-sm transition hover:bg-teal-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
