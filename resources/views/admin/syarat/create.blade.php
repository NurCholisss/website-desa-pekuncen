@extends('layouts.admin')
@section('title', 'Tambah Syarat Surat - Admin Panel')
@section('header-title', 'Tambah Syarat Surat Baru')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <form action="{{ route('admin.syarat-surat.store') }}" method="POST">
        @csrf
        <div class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Surat *</label>
                <select name="jenis_surat_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required id="jenis-surat-select">
                    <option value="">Pilih Nama Surat</option>
                    @foreach($jenisSurat as $item)
                        <option value="{{ $item->id }}" {{ request('jenis_surat_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_surat }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_surat_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="border-t pt-6">
                <div class="flex justify-between items-center mb-4">
                    <label class="block text-sm font-medium text-gray-700">Syarat-Syarat *</label>
                    <button type="button" class="text-sm bg-teal-100 text-teal-700 px-4 py-2 rounded-lg hover:bg-teal-200 transition" id="add-syarat-btn">
                        <i class="fas fa-plus mr-2"></i> Tambah Syarat
                    </button>
                </div>
                
                <div id="syarat-container" class="space-y-3">
                    <div class="syarat-row flex gap-2 items-end">
                        <div class="flex-1">
                            <input type="text" name="nama_syarat[]" value="" placeholder="Contoh: Fotokopi KTP"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" />
                        </div>
                        <button type="button" class="remove-syarat-btn text-red-500 hover:text-red-700 transition px-3 py-2" style="display: none;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                @error('nama_syarat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @error('nama_syarat.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        
        <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
            <a href="{{ route('admin.syarat-surat.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                <i class="fas fa-save mr-2"></i> Simpan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const addSyaratBtn = document.getElementById('add-syarat-btn');
    const syaratContainer = document.getElementById('syarat-container');
    
    addSyaratBtn.addEventListener('click', function(e) {
        e.preventDefault();
        addSyaratRow();
    });
    
    function addSyaratRow() {
        const newRow = document.createElement('div');
        newRow.className = 'syarat-row flex gap-2 items-end';
        newRow.innerHTML = `
            <div class="flex-1">
                <input type="text" name="nama_syarat[]" value="" placeholder="Contoh: Fotokopi KTP"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" />
            </div>
            <button type="button" class="remove-syarat-btn text-red-500 hover:text-red-700 transition px-3 py-2">
                <i class="fas fa-trash"></i>
            </button>
        `;
        
        const removeBtn = newRow.querySelector('.remove-syarat-btn');
        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            newRow.remove();
            updateRemoveButtons();
        });
        
        syaratContainer.appendChild(newRow);
        updateRemoveButtons();
    }
    
    function updateRemoveButtons() {
        const rows = syaratContainer.querySelectorAll('.syarat-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-syarat-btn');
            removeBtn.style.display = rows.length > 1 ? 'block' : 'none';
        });
    }
    
    // Initialize remove buttons on page load
    document.querySelectorAll('.remove-syarat-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            this.closest('.syarat-row').remove();
            updateRemoveButtons();
        });
    });
    updateRemoveButtons();
</script>
@endpush
@endsection