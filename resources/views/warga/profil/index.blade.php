@extends('layouts.warga')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-blue-600 p-6 text-white">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-teal-600 text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                    <p class="text-teal-100">{{ $user->email }}</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="h-full flex flex-col justify-end">
                        <label class="block text-sm text-gray-500 mb-1">Nama Lengkap</label>
                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                    </div>
                    <div class="h-full flex flex-col justify-end">
                        <label class="block text-sm text-gray-500 mb-1">Email</label>
                        <p class="font-medium text-gray-800">{{ $user->email }}</p>
                    </div>
                    <div class="h-full flex flex-col justify-end">
                        <label class="block text-sm text-gray-500 mb-1">NIK</label>
                        <p class="font-medium text-gray-800">{{ $user->nik ?? '-' }}</p>
                    </div>
                    <div class="h-full flex flex-col justify-end">
                        <label class="block text-sm text-gray-500 mb-1">Nomor HP</label>
                        <p class="font-medium text-gray-800">{{ $user->no_hp ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-2 h-full flex flex-col justify-end">
                        <label class="block text-sm text-gray-500 mb-1">Alamat</label>
                        <p class="font-medium text-gray-800">{{ $user->alamat ?? '-' }}</p>
                    </div>
                </div>
                
                <div class="pt-4 border-t">
                    <a href="{{ route('warga.profil.edit') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                        <i class="fas fa-edit mr-2"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection