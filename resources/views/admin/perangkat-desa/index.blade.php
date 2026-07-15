@extends('layouts.admin')

@section('title', 'Perangkat Desa - Admin Panel')
@section('header-title', 'Perangkat Desa')

@section('content')
<div class="space-y-6">
    <!-- Action Bar -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Perangkat Desa</h2>
            <p class="text-sm text-gray-600 mt-1">Kelola data perangkat desa dan struktur organisasi</p>
        </div>
        <a href="{{ route('admin.perangkat-desa.create') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
            <i class="fas fa-plus mr-2"></i> Tambah Perangkat
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($perangkatDesa as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-sm text-gray-900">{{ $loop->iteration + ($perangkatDesa->currentPage() - 1) * $perangkatDesa->perPage() }}</td>
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $item->jabatan }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $item->kontak ?? '-' }}</td>
                        <td class="px-6 py-3 text-sm">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.perangkat-desa.edit', $item) }}" class="text-teal-600 hover:text-teal-700 p-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.perangkat-desa.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 p-1" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-2 block"></i>
                            Belum ada perangkat desa
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($perangkatDesa->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            {{ $perangkatDesa->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
