@extends('layouts.admin')

@section('title', 'Edit UMKM - Admin Panel')
@section('header-title', 'Edit UMKM Desa')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-8">
    <form action="{{ route('admin.umkm.update', $umkm) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid gap-6">
            <div>
                <label class="font-medium text-gray-700">Nama UMKM</label>
                <input type="text" name="nama" value="{{ old('nama', $umkm->nama) }}" class="mt-2 w-full rounded-xl border border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Nama UMKM">
                @error('nama')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" rows="5" class="mt-2 w-full rounded-xl border border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Deskripsi singkat tentang UMKM">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                @error('deskripsi')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="font-medium text-gray-700">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $umkm->alamat) }}" class="mt-2 w-full rounded-xl border border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Alamat lokasi">
                    @error('alamat')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="font-medium text-gray-700">Kontak</label>
                    <input type="text" name="kontak" value="{{ old('kontak', $umkm->kontak) }}" class="mt-2 w-full rounded-xl border border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Nomor telepon atau WhatsApp">
                    @error('kontak')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="font-medium text-gray-700">Gambar/Thumbnail</label>
                    
                    @if($umkm->thumbnail)
                    <div class="mt-2 mb-3">
                        <span class="text-sm text-gray-500">Gambar saat ini:</span>
                        <img id="current-umkm-thumb" src="{{ asset('storage/'.$umkm->thumbnail) }}" alt="Thumbnail" class="mt-2 max-h-40 rounded-xl">
                    </div>
                    @endif

                    <div id="umkmDropzone" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-teal-500 transition mt-2">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                        <p class="text-gray-600">Klik atau drag & drop gambar untuk mengganti</p>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Max: 2MB</p>
                        <input type="file" name="thumbnail" id="umkmFileInput" class="hidden" accept="image/*">
                        <button type="button" onclick="document.getElementById('umkmFileInput').click()" class="mt-3 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition text-sm">
                            <i class="fas fa-folder-open mr-1"></i> Pilih File
                        </button>
                    </div>

                    <div id="umkm-preview" class="mt-4"></div>
                    @error('thumbnail')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="font-medium text-gray-700">Tanggal Publish</label>
                <input type="date" name="published_at" value="{{ old('published_at', optional($umkm->published_at)->format('Y-m-d')) }}" class="mt-2 w-full rounded-xl border border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500">
                @error('published_at')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-8 flex items-center gap-3">
            <button type="submit" class="px-6 py-3 bg-teal-600 text-white rounded-xl hover:bg-teal-700 transition">Perbarui</button>
            <a href="{{ route('admin.umkm.index') }}" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    (function(){
        const dropzone = document.getElementById('umkmDropzone');
        const input = document.getElementById('umkmFileInput');
        const preview = document.getElementById('umkm-preview');

        function clearPreview(){ preview.innerHTML = '<p class="text-gray-500 text-sm">Belum ada gambar yang dipilih</p>'; }
        clearPreview();

        function showPreview(file){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.innerHTML = `<img src="${e.target.result}" class="w-32 h-32 object-cover rounded">`;
                // hide current thumbnail preview if present
                const cur = document.getElementById('current-umkm-thumb');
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
