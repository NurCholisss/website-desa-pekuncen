@extends('layouts.app')

@section('title', 'Daftar - Desa Pekuncen')
@section('bodyClass', 'hero-gradient')

@section('content')
    <div class="hero-gradient py-20">
        <div class="container-custom mx-auto px-4">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] items-center">
                <div class="space-y-6">
                    <span class="inline-flex items-center rounded-full bg-teal-100 px-4 py-2 text-sm font-semibold text-teal-700">Daftar Warga Baru</span>
                    <h1 class="text-4xl font-bold tracking-tight text-gray-900">Bergabung dengan layanan desa Pekuncen</h1>
                    <p class="max-w-xl text-gray-600">Isi data diri Anda untuk mendapatkan akses layanan pengajuan surat dan pengaduan.</p>
                    <div class="grid gap-3 text-sm text-gray-600">
                        <p class="inline-flex items-center gap-2"><i class="fas fa-check-circle text-teal-600"></i> Proses pengajuan surat online</p>
                        <p class="inline-flex items-center gap-2"><i class="fas fa-check-circle text-teal-600"></i> Dukungan layanan masyarakat</p>
                        <p class="inline-flex items-center gap-2"><i class="fas fa-check-circle text-teal-600"></i> Kelola data diri dalam portal</p>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] shadow-2xl p-8 md:p-10">
                    <div class="text-center mb-8">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-teal-600 text-white shadow-lg">
                            <i class="fas fa-user-plus text-3xl"></i>
                        </div>
                        <h2 class="mt-4 text-2xl font-bold text-gray-800">Daftar Akun Baru</h2>
                        <p class="mt-2 text-sm text-gray-500">Lengkapi data berikut untuk membuat akun</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="name" value="{{ old('name') }}" required
                                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100 @error('name') border-red-500 @enderror"
                                           placeholder="Nama lengkap sesuai KTP">
                                </div>
                                @error('name') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                                    <input type="email" name="email" value="{{ old('email') }}" required
                                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100 @error('email') border-red-500 @enderror"
                                           placeholder="email@example.com">
                                </div>
                                @error('email') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK (16 digit) *</label>
                                <div class="relative">
                                    <i class="fas fa-id-card absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required
                                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100 @error('nik') border-red-500 @enderror"
                                           placeholder="1234567890123456">
                                </div>
                                @error('nik') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP</label>
                                <div class="relative">
                                    <i class="fas fa-phone absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                                           placeholder="081234567890">
                                </div>
                                @error('no_hp') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                <div class="relative">
                                    <i class="fas fa-map-marker-alt absolute left-3 top-3 text-gray-400"></i>
                                    <textarea name="alamat" rows="2"
                                              class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                                              placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                                </div>
                                @error('alamat') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-3 text-gray-400"></i>
                                    <input type="password" name="password" required
                                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100 @error('password') border-red-500 @enderror"
                                           placeholder="Minimal 8 karakter">
                                </div>
                                @error('password') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password *</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-3 text-gray-400"></i>
                                    <input type="password" name="password_confirmation" required
                                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 pl-11 text-sm text-gray-700 shadow-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                                           placeholder="Ulangi password">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="mt-6 w-full rounded-2xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">Daftar Sekarang</button>
                    </form>

                    <p class="mt-6 text-center text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:text-teal-700">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
