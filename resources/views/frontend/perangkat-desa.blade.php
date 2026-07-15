@extends('layouts.app')

@section('title', 'Perangkat Desa - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container-custom">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Perangkat Desa</span>
            </nav>
            
            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-600 to-blue-600 p-8 text-white">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-users text-white text-3xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">Perangkat Desa Pekuncen</h1>
                                <p class="text-teal-100 mt-1">Struktur organisasi pemerintah desa</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <!-- Struktur Organisasi -->
                        <div class="mb-10">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">Struktur Organisasi Pemerintah Desa</h2>
                            
                            @php
                                $kepalaDesa = $perangkatDesa['kepala_desa'] ?? collect();
                                $sekretaris = $perangkatDesa['sekretaris'] ?? collect();
                                $kasi = $perangkatDesa['kasi'] ?? collect();
                                $kaur = $perangkatDesa['kaur'] ?? collect();
                                $bpd = $perangkatDesa['bpd'] ?? collect();
                                $lembaga = $perangkatDesa['lembaga'] ?? collect();
                            @endphp

                            <!-- Kepala Desa -->
                            @if($kepalaDesa->count())
                            <div class="flex justify-center mb-6">
                                @foreach($kepalaDesa as $item)
                                <div class="bg-gradient-to-r from-teal-600 to-blue-600 text-white rounded-xl p-6 text-center w-80">
                                    <i class="fas fa-user-tie text-4xl mb-3"></i>
                                    <h3 class="text-xl font-bold">{{ $item->jabatan }}</h3>
                                    <p class="text-sm mt-2">{{ $item->nama }}</p>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="flex justify-center mb-8">
                                <div class="w-px h-8 bg-gray-300"></div>
                            </div>
                            @endif
                            
                            <!-- Sekretaris Desa -->
                            @if($sekretaris->count())
                            <div class="flex justify-center mb-10">
                                @foreach($sekretaris as $item)
                                <div class="bg-white border-2 border-teal-600 rounded-xl p-6 text-center w-80">
                                    <i class="fas fa-user-circle text-teal-600 text-4xl mb-3"></i>
                                    <h3 class="text-xl font-bold text-gray-800">{{ $item->jabatan }}</h3>
                                    <p class="text-gray-600 mt-2">{{ $item->nama }}</p>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="flex justify-center mb-8">
                                <div class="w-px h-8 bg-gray-300"></div>
                            </div>
                            @endif
                            
                            <!-- Kasi (3 columns) -->
                            @if($kasi->count())
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                                @foreach($kasi as $item)
                                <div class="bg-gray-50 rounded-xl p-5 text-center">
                                    <i class="fas fa-building text-teal-600 text-3xl mb-3"></i>
                                    <h4 class="font-semibold text-gray-800">{{ $item->jabatan }}</h4>
                                    <p class="text-sm text-gray-600 mt-2">{{ $item->nama }}</p>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            
                            <!-- Kaur (3 columns) -->
                            @if($kaur->count())
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                @foreach($kaur as $item)
                                <div class="bg-gray-50 rounded-xl p-5 text-center">
                                    <i class="fas fa-chalkboard-user text-blue-600 text-3xl mb-3"></i>
                                    <h4 class="font-semibold text-gray-800">{{ $item->jabatan }}</h4>
                                    <p class="text-sm text-gray-600 mt-2">{{ $item->nama }}</p>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        
                        <!-- Tabel Lengkap Perangkat Desa -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 border rounded-xl">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php $no = 1; @endphp
                                    @foreach($perangkatDesa as $kategoriGroup)
                                        @foreach($kategoriGroup as $item)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-3 text-sm text-gray-900">{{ $no++ }}</td>
                                            <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                                            <td class="px-6 py-3 text-sm text-gray-600">{{ $item->jabatan }}</td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- BPD dan Lembaga Desa -->
                        @if($bpd->count() || $lembaga->count())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                            @if($bpd->count())
                            <div class="bg-gray-50 rounded-xl p-5">
                                <h3 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-users text-teal-600 mr-2"></i>
                                    Badan Permusyawaratan Desa (BPD)
                                </h3>
                                <ul class="space-y-2 text-sm">
                                    @foreach($bpd as $item)
                                    <li class="flex justify-between py-1 border-b">
                                        <span class="font-semibold">{{ $item->jabatan }}</span>
                                        <span>{{ $item->nama }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            
                            @if($lembaga->count())
                            <div class="bg-gray-50 rounded-xl p-5">
                                <h3 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-hand-peace text-teal-600 mr-2"></i>
                                    Lembaga Kemasyarakatan
                                </h3>
                                <ul class="space-y-2 text-sm">
                                    @foreach($lembaga as $item)
                                    <li class="flex justify-between py-1 border-b">
                                        <span class="font-semibold">{{ $item->jabatan }}</span>
                                        <span>{{ $item->nama }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection