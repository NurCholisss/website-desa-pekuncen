@php
    $isAdmin = auth()->check() && method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin();
    $fileUrl = $isAdmin ? route('admin.anggaran.file', $anggaran) : route('anggaran.file', $anggaran);
    $downloadUrl = $isAdmin ? route('admin.anggaran.download', $anggaran) : route('anggaran.download', $anggaran);
@endphp

@extends($isAdmin ? 'layouts.admin' : 'layouts.app')

@section('title', 'Preview APBDes')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold">Preview Dokumen APBDes</h2>
            <p class="text-sm text-gray-600">{{ $anggaran->keterangan }}</p>
        </div>
        <div class="space-x-2">
            <a href="{{ $downloadUrl }}" class="px-3 py-2 bg-blue-600 text-white rounded">Download Excel</a>
            <a href="{{ $isAdmin ? route('admin.anggaran.index') : route('anggaran.index') }}" class="px-3 py-2 border rounded">Kembali</a>
        </div>
    </div>

    <div id="preview" class="overflow-auto border rounded p-3" style="min-height:400px; background:#fff"></div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
    (function(){
        const fileUrl = '{{ $fileUrl }}';
        fetch(fileUrl)
            .then(r => r.arrayBuffer())
            .then(data => {
                const workbook = XLSX.read(data, { type: 'array' });
                let html = '';
                workbook.SheetNames.forEach(name => {
                    const sheet = workbook.Sheets[name];
                    html += '<h3 class="text-sm font-medium mt-4">' + name + '</h3>';
                    html += XLSX.utils.sheet_to_html(sheet);
                });
                document.getElementById('preview').innerHTML = html;
            })
            .catch(err => {
                document.getElementById('preview').innerHTML = '<p class="text-red-500">Gagal memuat file.</p>';
                console.error(err);
            });
    })();
</script>
@endpush
@endsection