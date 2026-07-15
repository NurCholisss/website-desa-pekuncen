@extends('layouts.admin')
@section('title', 'Tambah Galeri Program - Admin Panel')
@section('header-title', 'Tambah Program Baru')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Program</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Contoh: Program Perbaikan Jalan Desa" required>
                @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Program</label>
                <textarea name="deskripsi" rows="10" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Jelaskan tentang program, kegiatan, atau acara penting..." required></textarea>
                <p class="text-xs text-gray-500 mt-1">Deskripsi yang jelas dan terperinci akan membantu masyarakat memahami program</p>
                @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail/Gambar Utama</label>

                <div id="thumbnailDropzoneGaleri" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-teal-500 transition">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Klik atau drag & drop gambar disini</p>
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Max: 2MB</p>
                    <input type="file" name="thumbnail" id="thumbnailInputGaleri" class="hidden" accept="image/*">
                    <button type="button" onclick="document.getElementById('thumbnailInputGaleri').click()" class="mt-3 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition text-sm">
                        <i class="fas fa-folder-open mr-1"></i> Pilih File
                    </button>
                </div>

                <div id="thumb-preview-galeri" class="mt-4"></div>
                @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Publikasi</label>
                    <input type="datetime-local" name="published_at" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>
        </div>
        
        <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
            <a href="{{ route('admin.galeri.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100">Batal</a>
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan & Lanjut Upload Media</button>
        </div>
    </form>
</div>
@endsection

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
