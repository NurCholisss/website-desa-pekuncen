@extends('layouts.app')

@section('title', 'APBDes')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container-custom">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold">Dokumen APBDes</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-sm text-gray-700">
                            <th class="px-4 py-2 text-left">No</th>
                            <th class="px-4 py-2 text-left">Keterangan</th>
                            <th class="px-4 py-2 text-left">Nama File</th>
                            <th class="px-4 py-2 text-center">Preview</th>
                            <th class="px-4 py-2 text-center">Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggaran as $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $loop->iteration + ($anggaran->currentPage()-1)*$anggaran->perPage() }}</td>
                            <td class="px-4 py-3">{{ Str::limit($item->keterangan, 100) }}</td>
                            <td class="px-4 py-3">{{ basename($item->file_excel) }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('anggaran.preview', $item) }}" class="text-teal-600 hover:text-teal-800" title="Preview">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('anggaran.download', $item) }}" class="text-blue-600 hover:text-blue-800" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada dokumen APBDes.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $anggaran->links() }}</div>
        </div>
    </div>
</div>
@endsection