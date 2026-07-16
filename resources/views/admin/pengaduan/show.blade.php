@extends('layouts.admin')
@section('title', 'Detail Pengaduan - Admin Panel')
@section('header-title', 'Detail Pengaduan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Informasi Pengaduan</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Pengadu</p>
                    <p class="font-medium">{{ $pengaduan->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $pengaduan->status == 'dikirim' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $pengaduan->status == 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $pengaduan->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pengaduan</p>
                    <p class="font-medium">{{ $pengaduan->created_at->format('d F Y H:i') }}</p>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-2">Judul Pengaduan</p>
                <p class="font-medium text-gray-900">{{ $pengaduan->judul }}</p>
            </div>
            
            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-2">Isi Pengaduan</p>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-700">
                    {{ $pengaduan->isi }}
                </div>
            </div>
            
            @if($pengaduan->media && $pengaduan->media->count())
            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-2">Bukti Pendukung</p>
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
            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-2">Balasan Admin</p>
                <div class="bg-green-50 rounded-lg p-4 text-gray-700 border-l-4 border-green-500">
                    {{ $pengaduan->balasan_admin }}
                </div>
            </div>
            @endif
        </div>
    </div>
    
    @if($pengaduan->status != 'selesai')
    <div class="bg-white rounded-xl shadow-sm mt-6">
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800">Balas Pengaduan</h3>
        </div>
        <form action="{{ route('admin.pengaduan.balas', $pengaduan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                        <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Balasan</label>
                    <textarea name="balasan_admin" rows="5" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" 
                              placeholder="Tulis balasan untuk pengadu..." required>{{ old('balasan_admin', $pengaduan->balasan_admin) }}</textarea>
                </div>
            </div>
            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('admin.pengaduan.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Kembali
                </a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Balasan
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="mt-6 text-center">
        <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke daftar pengaduan
        </a>
    </div>
    @endif
</div>
@endsection