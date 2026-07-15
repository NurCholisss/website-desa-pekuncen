@extends('layouts.admin')
@section('title', 'Syarat Surat - Admin Panel')
@section('header-title', 'Kelola Syarat Surat')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-semibold text-gray-800">Daftar Syarat Surat</h3>
        <a href="{{ route('admin.syarat-surat.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
            <i class="fas fa-plus mr-2"></i> Tambah Syarat
        </a>
    </div>
    
    <div class="p-6">
        <div class="space-y-6">
            @forelse($jenisSurat as $surat)
            <div class="border rounded-lg p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h4 class="font-semibold text-gray-800 text-lg">{{ $surat->nama_surat }}</h4>
                        <p class="text-sm text-gray-500">{{ $surat->syaratSurat->count() }} syarat</p>
                    </div>
                </div>
                
                @if($surat->syaratSurat->count() > 0)
                <div class="bg-gray-50 rounded p-4 mb-4">
                    <ul class="space-y-2">
                        @foreach($surat->syaratSurat as $syarat)
                        <li class="flex justify-between items-center group">
                            <span class="text-gray-700">
                                <i class="fas fa-check text-teal-500 mr-2"></i>{{ $syarat->syarat }}
                            </span>
                            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                <a href="{{ route('admin.syarat-surat.edit', $syarat) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.syarat-surat.destroy', $syarat) }}" method="POST" class="inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @else
                <div class="bg-gray-50 rounded p-4 mb-4 text-center text-gray-500 text-sm">
                    <i class="fas fa-info-circle mr-2"></i>Belum ada syarat untuk jenis surat ini
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-12">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-4 block"></i>
                <p class="text-gray-500">Belum ada data syarat surat</p>
            </div>
            @endforelse
        </div>
        
        <div class="mt-6">
            {{ $jenisSurat->links() }}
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