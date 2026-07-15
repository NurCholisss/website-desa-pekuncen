@extends('layouts.warga')

@section('title', 'Ajukan Surat')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b">
            <h2 class="text-xl font-semibold text-gray-800">Form Pengajuan Surat</h2>
            <p class="text-sm text-gray-500 mt-1">Isi form berikut untuk mengajukan surat secara online</p>
        </div>
        
        <form action="{{ route('warga.pengajuan-surat.store') }}" method="POST" enctype="multipart/form-data" id="pengajuanForm">
            @csrf
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat *</label>
                    <select name="jenis_surat_id" id="jenis_surat_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                        <option value="">Pilih jenis surat</option>
                        @foreach($jenisSurat as $item)
                            <option value="{{ $item->id }}" {{ old('jenis_surat_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_surat }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_surat_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <!-- Syarat Surat -->
                <div id="syarat-container" class="hidden">
                    <div class="bg-blue-50 rounded-lg p-4 mb-4">
                        <h3 class="font-semibold text-blue-800 mb-2">Persyaratan yang harus diupload:</h3>
                        <ul id="syarat-list" class="space-y-2 text-sm text-blue-700">
                        </ul>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Dokumen *</label>
                    
                    <!-- Multiple file input dengan preview -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-teal-500 transition" id="dropzone">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-600">Klik atau drag & drop file disini</p>
                        <p class="text-xs text-gray-500 mt-1">Anda bisa memilih multiple file sekaligus</p>
                        <input type="file" name="files[]" id="fileInput" class="hidden" multiple accept=".pdf,.jpg,.jpeg,.png">
                        <button type="button" onclick="document.getElementById('fileInput').click()" class="mt-3 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition text-sm">
                            <i class="fas fa-folder-open mr-1"></i> Pilih File
                        </button>
                    </div>
                    
                    <!-- Preview File List -->
                    <div id="file-preview" class="mt-4 space-y-2"></div>
                    
                    <p class="text-xs text-gray-500 mt-2">Format: PDF, JPG, JPEG, PNG. Max: 2MB per file</p>
                    @error('files.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                <a href="{{ route('warga.pengajuan-surat.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Data syarat surat dari server
    const syaratSurat = @json($jenisSurat->mapWithKeys(function($item) {
        return [$item->id => $item->syaratSurat->pluck('syarat')];
    }));
    
    // Tampilkan syarat saat jenis surat dipilih
    document.getElementById('jenis_surat_id').addEventListener('change', function() {
        const jenisId = this.value;
        const syaratList = syaratSurat[jenisId] || [];
        const container = document.getElementById('syarat-container');
        const listElement = document.getElementById('syarat-list');
        
        if (syaratList.length > 0) {
            container.classList.remove('hidden');
            listElement.innerHTML = syaratList.map(syarat => 
                `<li><i class="fas fa-check-circle text-green-600 mr-2"></i> ${syarat}</li>`
            ).join('');
        } else {
            container.classList.add('hidden');
        }
    });
    
    // Multiple file upload dengan preview
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('file-preview');
    let selectedFiles = [];
    
    fileInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            // Validasi ukuran file (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert(`File ${file.name} melebihi batas 2MB`);
                return;
            }
            
            // Validasi tipe file
            const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                alert(`File ${file.name} format tidak didukung. Gunakan PDF, JPG, JPEG, atau PNG.`);
                return;
            }
            
            selectedFiles.push(file);
        });
        
        // Tampilkan preview
        displayPreview();
    });
    
    function displayPreview() {
        filePreview.innerHTML = '';
        
        if (selectedFiles.length === 0) {
            filePreview.innerHTML = '<p class="text-gray-500 text-sm text-center">Belum ada file yang dipilih</p>';
            return;
        }
        
        selectedFiles.forEach((file, index) => {
            const fileType = file.type;
            let icon = '<i class="fas fa-file-pdf text-red-500 text-2xl"></i>';
            
            if (fileType.includes('image')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.querySelector(`#preview-img-${index}`);
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(file);
                icon = `<img id="preview-img-${index}" class="w-10 h-10 object-cover rounded">`;
            } else if (fileType.includes('pdf')) {
                icon = '<i class="fas fa-file-pdf text-red-500 text-2xl"></i>';
            } else {
                icon = '<i class="fas fa-file-alt text-gray-500 text-2xl"></i>';
            }
            
            const fileSize = (file.size / 1024).toFixed(2) + ' KB';
            
            const div = document.createElement('div');
            div.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg';
            div.innerHTML = `
                <div class="flex items-center space-x-3 flex-1">
                    <div class="w-10 h-10 flex items-center justify-center">
                        ${icon}
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-800 text-sm">${file.name}</p>
                        <p class="text-xs text-gray-500">${fileSize}</p>
                    </div>
                </div>
                <button type="button" onclick="removeFile(${index})" class="text-red-600 hover:text-red-700">
                    <i class="fas fa-times"></i>
                </button>
            `;
            filePreview.appendChild(div);
        });
    }
    
    function removeFile(index) {
        selectedFiles.splice(index, 1);
        
        // Update file input
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
        
        displayPreview();
    }
    
    // Submit form - pastikan semua file terkirim
    document.getElementById('pengajuanForm').addEventListener('submit', function(e) {
        if (selectedFiles.length === 0) {
            e.preventDefault();
            alert('Silakan pilih minimal 1 file dokumen');
            return;
        }
        
        // Update file input dengan selectedFiles
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    });
    
    // Drag & drop functionality
    const dropzone = document.getElementById('dropzone');
    
    dropzone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropzone.classList.add('border-teal-500', 'bg-teal-50');
    });
    
    dropzone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-teal-500', 'bg-teal-50');
    });
    
    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-teal-500', 'bg-teal-50');
        
        const files = Array.from(e.dataTransfer.files);
        files.forEach(file => {
            if (file.size <= 2 * 1024 * 1024) {
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                if (allowedTypes.includes(file.type)) {
                    selectedFiles.push(file);
                } else {
                    alert(`File ${file.name} format tidak didukung`);
                }
            } else {
                alert(`File ${file.name} melebihi batas 2MB`);
            }
        });
        
        displayPreview();
    });
</script>
@endpush
@endsection