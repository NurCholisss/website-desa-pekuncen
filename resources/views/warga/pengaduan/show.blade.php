@extends('layouts.warga')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">{{ $pengaduan->judul }}</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $pengaduan->created_at->format('d F Y H:i') }}
                    </p>
                </div>
                <span class="px-3 py-1 text-xs rounded-full 
                    @if($pengaduan->status == 'dikirim') bg-yellow-100 text-yellow-800
                    @elseif($pengaduan->status == 'diproses') bg-blue-100 text-blue-800
                    @else bg-green-100 text-green-800 @endif">
                    @if($pengaduan->status == 'dikirim') Menunggu Respon
                    @elseif($pengaduan->status == 'diproses') Sedang Diproses
                    @else Selesai @endif
                </span>
            </div>
        </div>
        
        <div class="p-6">
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Isi Pengaduan</h3>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-700 whitespace-pre-wrap">
                    {{ $pengaduan->isi }}
                </div>
            </div>
            
            @if($pengaduan->media && $pengaduan->media->count())
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Bukti Pendukung</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($pengaduan->media as $m)
                        @php($mime = $m->mime ?? '')
                        @if($mime && \Illuminate\Support\Str::startsWith($mime, 'image'))
                            <img src="{{ Storage::url($m->path_file ?? '') }}" alt="{{ $m->nama_file ?? 'File' }}" class="w-full rounded-lg object-contain" />
                        @elseif($mime && \Illuminate\Support\Str::startsWith($mime, 'video'))
                            <video controls class="w-full rounded-lg">
                                <source src="{{ Storage::url($m->path_file ?? '') }}" type="{{ $mime }}">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            <a href="{{ Storage::url($m->path_file ?? '') }}" target="_blank" class="text-teal-600">Download: {{ $m->nama_file ?? 'File' }}</a>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            @if($pengaduan->balasan_admin)
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                    <i class="fas fa-reply text-green-600 mr-2"></i>
                    Balasan dari Admin
                </h3>
                <div class="bg-green-50 rounded-lg p-4 text-gray-700 border-l-4 border-green-500">
                    {{ $pengaduan->balasan_admin }}
                </div>
                <p class="text-xs text-gray-400 mt-2">
                    Dibalas pada: {{ $pengaduan->updated_at->format('d F Y H:i') }}
                </p>
            </div>
            @else
            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <i class="fas fa-clock text-yellow-600 text-2xl mb-2 block"></i>
                <p class="text-yellow-800">Pengaduan Anda sedang menunggu respon dari admin.</p>
                <p class="text-sm text-yellow-600 mt-1">Terima kasih atas kesabaran Anda.</p>
            </div>
            @endif
        </div>
    </div>
    
    <div class="text-center">
        <a href="{{ route('warga.pengaduan.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke daftar pengaduan
        </a>
    </div>
</div>
@endsection