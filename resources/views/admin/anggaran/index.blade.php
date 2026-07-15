@extends('layouts.admin')
@section('title', 'Anggaran - Admin Panel')
@section('header-title', 'Kelola Anggaran Desa')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h3 class="font-semibold text-gray-800">Daftar Dokumen APBDes</h3>
                <p class="text-sm text-gray-500">Daftar file Excel APBDes yang sudah diunggah admin.</p>
            </div>
            <a href="{{ route('admin.anggaran.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                <i class="fas fa-plus mr-2"></i> Tambah File
            </a>
        </div>

        <div class="p-6">
            <div class="table-responsive">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama File</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($anggaran as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-900">{{ $loop->iteration + ($anggaran->currentPage()-1)*$anggaran->perPage() }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ Str::limit($item->keterangan, 80) }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ basename($item->file_excel) }}</td>
                            <td class="px-4 py-2 text-center text-sm text-gray-900">
                                <div class="inline-flex items-center gap-3 justify-center">
                                    <a href="{{ route('admin.anggaran.preview', $item) }}" class="text-teal-600 hover:text-teal-800" title="Preview">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.anggaran.download', $item) }}" class="text-blue-600 hover:text-blue-800" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <a href="{{ route('admin.anggaran.edit', $item) }}" class="text-gray-700 hover:text-gray-900" title="Ganti">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.anggaran.destroy', $item) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                Belum ada dokumen APBDes.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $anggaran->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if(!confirm('Yakin ingin menghapus dokumen APBDes ini?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush
@endsection