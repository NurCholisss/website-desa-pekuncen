@extends('layouts.app')

@section('title', 'Lupa Password - Desa Pekuncen')
@section('bodyClass', 'hero-gradient')

@section('content')
    <div class="hero-gradient py-20">
        <div class="container-custom mx-auto px-4">
            <div class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr] items-center">
                <div class="space-y-6 text-white">
                    <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold tracking-wide text-white/90">Reset Password</span>
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight">Lupa password?</h1>
                    <p class="max-w-xl text-lg text-teal-100">Masukkan email akun Anda dan password baru yang ingin Anda pakai.</p>
                </div>

                <div class="bg-white rounded-[2rem] p-8 md:p-10 shadow-2xl">
                    <div class="text-center mb-8">
                        <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-teal-600 text-white shadow-lg">
                            <i class="fas fa-envelope-open-text text-3xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800">Reset password</h2>
                        <p class="mt-2 text-sm text-gray-500">Isi email dan password baru Anda di bawah ini.</p>
                    </div>

                    @if(session('status'))
                        <div class="mb-4 rounded-lg border-l-4 border-teal-500 bg-teal-50 p-4 text-sm text-teal-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-4 top-4 text-gray-400"></i>
                                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                           class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 pl-12 text-sm text-gray-700 shadow-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-100 @error('email') border-red-500 @enderror"
                                           placeholder="email@example.com">
                                </div>
                                @error('email') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-4 text-gray-400"></i>
                                    <input type="password" name="password" required
                                           class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 pl-12 text-sm text-gray-700 shadow-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-100 @error('password') border-red-500 @enderror"
                                           placeholder="Minimal 8 karakter">
                                </div>
                                @error('password') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-4 text-gray-400"></i>
                                    <input type="password" name="password_confirmation" required
                                           class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 pl-12 text-sm text-gray-700 shadow-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                                           placeholder="Ulangi password baru">
                                </div>
                            </div>

                            <button type="submit" class="w-full rounded-2xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">Reset password</button>
                        </div>
                    </form>

                    <p class="mt-6 text-center text-sm text-gray-500">Ingat password Anda? <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:text-teal-700">Masuk</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection