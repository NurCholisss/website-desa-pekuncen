@extends('layouts.admin')

@section('title', 'Kelola Akun - Admin Panel')
@section('header-title', 'Kelola Akun')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Akun</h3>
                <p class="text-sm text-gray-500">Kelola akun admin dan warga.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center rounded-lg bg-teal-600 px-4 py-2 text-white hover:bg-teal-700 transition">
                <i class="fas fa-plus mr-2"></i> Buat Akun Baru
            </a>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET" class="mb-6 grid gap-4 md:grid-cols-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama, email, atau NIK"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                <select name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">Semua role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="warga" {{ request('role') === 'warga' ? 'selected' : '' }}>Warga</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-teal-600 px-4 py-2 text-white hover:bg-teal-700 transition">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="w-full inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                    Reset
                </a>
            </div>
        </form>
<!-- 
        <div class="flex items-center justify-between mb-6 gap-3">
            <div></div>
            <a href="{{ route('admin.users.export', request()->only(['search', 'role'])) }}" class="inline-flex items-center rounded-lg bg-slate-700 px-4 py-2 text-white hover:bg-slate-800 transition">
                <i class="fas fa-file-csv mr-2"></i> Export CSV
            </a>
        </div> -->

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terdaftar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->nik ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-teal-100 text-teal-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->no_hp ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->alamat ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400" title="Tidak bisa menghapus akun sendiri">
                                        <i class="fas fa-user-lock"></i>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            Belum ada akun terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
