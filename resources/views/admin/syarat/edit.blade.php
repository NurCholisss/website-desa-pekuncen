@extends('layouts.admin')
@section('title', 'Edit Syarat Surat - Admin Panel')
@section('header-title', 'Kelola Syarat Surat')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b">
        <h3 class="font-semibold text-gray-800 mb-4">Kelola Syarat untuk: <span class="text-teal-600">{{ $syaratSurat->jenisSurat->nama_surat }}</span></h3>
        
        <div class="bg-gray-50 rounded-lg p-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Surat</label>
            <input type="text" value="{{ $syaratSurat->jenisSurat->nama_surat }}" disabled
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" />
        </div>
    </div>
    
    <div class="p-6">
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-semibold text-gray-800">Daftar Syarat-Syarat</h4>
                <button type="button" class="text-sm bg-teal-100 text-teal-700 px-4 py-2 rounded-lg hover:bg-teal-200 transition" id="add-new-syarat-btn">
                    <i class="fas fa-plus mr-2"></i> Tambah Syarat Baru
                </button>
            </div>
            
            <div id="syarat-list" class="space-y-3">
                @forelse($syaratSurat->jenisSurat->syaratSurat as $syarat)
                <div class="syarat-item flex gap-3 items-center p-3 bg-gray-50 rounded-lg group hover:bg-gray-100 transition">
                    <div class="flex-1">
                        @if($syarat->id == $syaratSurat->id)
                        <form action="{{ route('admin.syarat-surat.update', $syarat) }}" method="POST" class="update-syarat-form flex gap-2 items-center">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="jenis_surat_id" value="{{ $syaratSurat->jenis_surat_id }}">
                            <input type="text" name="nama_syarat" value="{{ old('nama_syarat', $syarat->syarat) }}" 
                                   class="flex-1 border border-teal-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                            <button type="submit" class="text-teal-600 hover:text-teal-800 font-medium text-sm">Simpan</button>
                            <a href="{{ route('admin.syarat-surat.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
                        </form>
                        @else
                        <p class="text-gray-700">{{ $syarat->syarat }}</p>
                        @endif
                    </div>
                    
                    @if($syarat->id != $syaratSurat->id)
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
                    @endif
                </div>
                @empty
                <div class="text-center py-6 text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>Belum ada syarat untuk jenis surat ini
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Form untuk tambah syarat baru -->
        <div id="new-syarat-form" class="border-t pt-6" style="display: none;">
            <h4 class="font-semibold text-gray-800 mb-4">Tambah Syarat Baru</h4>
            <form action="{{ route('admin.syarat-surat.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="jenis_surat_id" value="{{ $syaratSurat->jenis_surat_id }}">
                
                <div id="new-syarat-container" class="space-y-3">
                    <div class="new-syarat-row flex gap-2 items-end">
                        <div class="flex-1">
                            <input type="text" name="nama_syarat[]" value="" placeholder="Contoh: Fotokopi KTP"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" />
                        </div>
                        <button type="button" class="remove-new-syarat-btn text-red-500 hover:text-red-700 transition px-3 py-2" style="display: none;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3">
                    <button type="button" class="add-new-syarat-row-btn text-sm bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-plus mr-2"></i> Tambah Baris
                    </button>
                    <button type="button" class="cancel-new-syarat-btn px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                        <i class="fas fa-save mr-2"></i> Simpan Syarat Baru
                    </button>
                </div>
            </form>
        </div>
        
        <div class="mt-6 border-t pt-6">
            <a href="{{ route('admin.syarat-surat.index') }}" class="text-teal-600 hover:text-teal-700">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Syarat
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const addNewSyaratBtn = document.getElementById('add-new-syarat-btn');
    const newSyaratForm = document.getElementById('new-syarat-form');
    const cancelNewSyaratBtn = document.querySelector('.cancel-new-syarat-btn');
    const addNewSyaratRowBtn = document.querySelector('.add-new-syarat-row-btn');
    const newSyaratContainer = document.getElementById('new-syarat-container');
    
    addNewSyaratBtn.addEventListener('click', function() {
        newSyaratForm.style.display = 'block';
        addNewSyaratBtn.style.display = 'none';
    });
    
    cancelNewSyaratBtn.addEventListener('click', function() {
        newSyaratForm.style.display = 'none';
        addNewSyaratBtn.style.display = 'block';
        newSyaratContainer.innerHTML = `
            <div class="new-syarat-row flex gap-2 items-end">
                <div class="flex-1">
                    <input type="text" name="nama_syarat[]" value="" placeholder="Contoh: Fotokopi KTP"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" />
                </div>
                <button type="button" class="remove-new-syarat-btn text-red-500 hover:text-red-700 transition px-3 py-2" style="display: none;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
    });
    
    addNewSyaratRowBtn.addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'new-syarat-row flex gap-2 items-end';
        newRow.innerHTML = `
            <div class="flex-1">
                <input type="text" name="nama_syarat[]" value="" placeholder="Contoh: Fotokopi KTP"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" />
            </div>
            <button type="button" class="remove-new-syarat-btn text-red-500 hover:text-red-700 transition px-3 py-2">
                <i class="fas fa-trash"></i>
            </button>
        `;
        
        const removeBtn = newRow.querySelector('.remove-new-syarat-btn');
        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            newRow.remove();
            updateRemoveNewSyaratButtons();
        });
        
        newSyaratContainer.appendChild(newRow);
        updateRemoveNewSyaratButtons();
    });
    
    function updateRemoveNewSyaratButtons() {
        const rows = newSyaratContainer.querySelectorAll('.new-syarat-row');
        rows.forEach((row) => {
            const removeBtn = row.querySelector('.remove-new-syarat-btn');
            removeBtn.style.display = rows.length > 1 ? 'block' : 'none';
        });
    }
    
    // Initialize delete forms with confirmation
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