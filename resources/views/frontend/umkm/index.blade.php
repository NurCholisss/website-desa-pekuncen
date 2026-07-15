@extends('layouts.app')

@section('title', 'UMKM Desa - Desa Pekuncen')

@section('content')
<div class="container-custom py-20">
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-bold text-gray-900">UMKM Desa</h1>
    </div>

    @if($umkms->count())
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($umkms as $item)
        <article class="bg-white rounded-3xl shadow-sm overflow-hidden hover:shadow-lg transition">
            <a href="{{ route('umkm.show', $item->slug) }}" class="block">
                <div class="h-56 bg-gray-100 overflow-hidden">
                    @if($item->thumbnail)
                        <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-teal-50 to-blue-50 flex items-center justify-center text-teal-700 text-lg font-semibold">Tanpa Gambar</div>
                    @endif
                </div>
                <div class="p-6">
                    <h2 class="mt-4 text-xl font-semibold text-gray-900">{{ $item->nama }}</h2>
                    <p class="mt-3 text-gray-600 line-clamp-3">{{ $item->deskripsi }}</p>
                    <div class="mt-4 text-sm text-gray-500">
                        <p>{{ $item->alamat ?? 'Alamat belum tersedia' }}</p>
                    </div>
                </div>
            </a>
        </article>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $umkms->links() }}
    </div>
    @else
    <div class="bg-white rounded-3xl shadow-sm p-10 text-center">
        <h2 class="text-2xl font-semibold text-gray-800">Belum ada UMKM</h2>
        <p class="mt-3 text-gray-500">Silakan cek kembali nanti atau hubungi admin untuk menambahkan data.</p>
    </div>
    @endif
</div>
@endsection
