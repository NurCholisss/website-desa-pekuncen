@extends('layouts.admin')
@section('title', 'Detail Jenis Surat - Admin Panel')
@section('header-title', 'Detail Jenis Surat')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Informasi Jenis Surat</h3>
            <div class="space-x-2">
                <a href="{{ route('admin.jenis-surat.edit', $jenisSurat) }}" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Nama Surat</p>
                    <p class="font-medium text-gray-900">{{ $jenisSurat->nama_surat }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Dibuat Pada</p>
                    <p class="font-medium text-gray-900">{{ $jenisSurat->created_at->format('d F Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Terakhir Update</p>
                    <p class="font-medium text-gray-900">{{ $jenisSurat->updated_at->format('d F Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Jumlah Syarat</p>
                    <p class="font-medium text-gray-900">{{ $jenisSurat->syaratSurat->count() }} syarat</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
                    <p class="text-gray-700">{{ $jenisSurat->deskripsi ?: '-' }}</p>
                </div>
                
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Daftar Syarat Surat</h3>
            <a href="{{ route('admin.syarat-surat.create', ['jenis_surat_id' => $jenisSurat->id]) }}" class="text-sm text-teal-600 hover:text-teal-700">
                <i class="fas fa-plus"></i> Tambah Syarat
            </a>
        </div>
        <div class="p-6">
            <div class="table-responsive">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Syarat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($jenisSurat->syaratSurat as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->syarat }}</td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('admin.syarat-surat.edit', $item) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.syarat-surat.destroy', $item) }}" method="POST" class="inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-list-check text-4xl mb-2 block"></i>
                                Belum ada syarat untuk jenis surat ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if(!confirm('Yakin ingin menghapus syarat ini?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush
@endsection