@extends('layouts.warga')

@section('title', 'Pengaduan Saya')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pengaduan Saya</h1>
            <p class="text-gray-600 text-sm mt-1">Daftar semua pengaduan yang telah Anda sampaikan</p>
        </div>
        <a href="{{ route('warga.pengaduan.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center">
            <i class="fas fa-plus mr-2"></i> Pengaduan Baru
        </a>
    </div>
    
    <div class="space-y-4">
        @forelse($pengaduan as $item)
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <i class="fas fa-comment-dots text-purple-600"></i>
                        <h3 class="font-semibold text-gray-800">{{ $item->judul }}</h3>
                    </div>
                    <p class="text-gray-600 text-sm line-clamp-2">{{ Str::limit($item->isi, 100) }}</p>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $item->created_at->format('d F Y H:i') }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="inline-block px-3 py-1 text-xs rounded-full 
                        @if($item->status == 'dikirim') bg-yellow-100 text-yellow-800
                        @elseif($item->status == 'diproses') bg-blue-100 text-blue-800
                        @else bg-green-100 text-green-800 @endif">
                        @if($item->status == 'dikirim') Menunggu Respon
                        @elseif($item->status == 'diproses') Diproses
                        @else Selesai @endif
                    </span>
                    <div class="mt-2">
                        <a href="{{ route('warga.pengaduan.show', $item) }}" class="text-purple-600 hover:text-purple-700 text-sm">
                            Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <i class="fas fa-comments text-5xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Belum ada pengaduan</p>
            <a href="{{ route('warga.pengaduan.create') }}" class="inline-block mt-3 text-purple-600 hover:text-purple-700">
                Sampaikan pengaduan pertama Anda
            </a>
        </div>
        @endforelse
    </div>
    
    <div class="mt-4">
        {{ $pengaduan->links() }}
    </div>
</div>
@endsection