@extends('layouts.admin')
@section('title', 'Edit Galeri Program - Admin Panel')
@section('header-title', 'Edit Program')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-edit mr-2 text-teal-600"></i>Edit Program
                </h3>
            </div>
            
            <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul Program</label>
                        <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Program</label>
                        <textarea name="deskripsi" rows="10" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                    </div>
                    
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail Saat Ini</label>
                                @if($galeri->thumbnail)
                                    <img id="current-thumb-galeri" src="{{ Storage::url($galeri->thumbnail) }}" class="w-32 h-32 object-cover rounded mb-2">
                                @else
                                    <div id="current-thumb-galeri" class="w-32 h-32 bg-gray-200 rounded flex items-center justify-center mb-2">
                                        <i class="fas fa-image text-gray-400 text-3xl"></i>
                                    </div>
                                @endif

                                <div id="thumbnailDropzoneGaleri" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-teal-500 transition">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600">Klik atau drag & drop gambar untuk mengganti thumbnail</p>
                                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Max: 2MB</p>
                                    <input type="file" name="thumbnail" id="thumbnailInputGaleri" class="hidden" accept="image/*">
                                    <button type="button" onclick="document.getElementById('thumbnailInputGaleri').click()" class="mt-3 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition text-sm">
                                        <i class="fas fa-folder-open mr-1"></i> Pilih File
                                    </button>
                                </div>

                                <div id="thumb-preview-galeri" class="mt-4"></div>
                                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti thumbnail</p>
                            </div>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Publikasi</label>
                            <input type="datetime-local" name="published_at" value="{{ $galeri->published_at ? date('Y-m-d\TH:i', strtotime($galeri->published_at)) : '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                        </div>
                    </div>
                </div>
                
                <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
                    <a href="{{ route('admin.galeri.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Update Program</button>
                </div>
            </form>
        </div>
    </div>

@push('scripts')
<script>
    (function(){
        const dropzone = document.getElementById('thumbnailDropzoneGaleri');
        const input = document.getElementById('thumbnailInputGaleri');
        const preview = document.getElementById('thumb-preview-galeri');

        function clearPreview(){ preview.innerHTML = '<p class="text-gray-500 text-sm">Belum ada gambar yang dipilih</p>'; }
        clearPreview();

        function showPreview(file){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.innerHTML = `<img src="${e.target.result}" class="w-32 h-32 object-cover rounded">`;
                // hide current thumbnail preview if present
                const cur = document.getElementById('current-thumb-galeri');
                if(cur) cur.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        input.addEventListener('change', function(e){
            const file = e.target.files[0];
            if(!file) { clearPreview(); return; }
            if(file.size > 2 * 1024 * 1024){ alert('File ' + file.name + ' melebihi batas 2MB'); input.value = ''; clearPreview(); return; }
            if(!file.type.startsWith('image/')){ alert('Format tidak didukung. Gunakan JPG atau PNG.'); input.value = ''; clearPreview(); return; }
            showPreview(file);
        });

        dropzone.addEventListener('dragover', function(e){ e.preventDefault(); dropzone.classList.add('border-teal-500','bg-teal-50'); });
        dropzone.addEventListener('dragleave', function(e){ e.preventDefault(); dropzone.classList.remove('border-teal-500','bg-teal-50'); });
        dropzone.addEventListener('drop', function(e){
            e.preventDefault(); dropzone.classList.remove('border-teal-500','bg-teal-50');
            const files = Array.from(e.dataTransfer.files);
            if(files.length === 0) return;
            const file = files[0];
            if(file.size > 2 * 1024 * 1024){ alert('File ' + file.name + ' melebihi batas 2MB'); return; }
            if(!file.type.startsWith('image/')){ alert('Format tidak didukung. Gunakan JPG atau PNG.'); return; }
            const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files; showPreview(file);
        });
    })();
</script>
@endpush
@endsection
