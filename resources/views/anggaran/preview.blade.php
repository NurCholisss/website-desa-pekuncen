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

    <div class="space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $downloadUrl }}" class="px-3 py-2 bg-blue-600 text-white rounded">Download Excel</a>
            <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="px-3 py-2 bg-gray-100 text-gray-700 rounded border border-gray-200 hover:bg-gray-200">Buka Excel Asli</a>
            <a href="{{ $isAdmin ? route('admin.anggaran.index') : route('anggaran.index') }}" class="px-3 py-2 border rounded">Kembali</a>
        </div>
        <div id="preview" class="overflow-auto border rounded p-3 bg-white shadow-sm" style="min-height:400px"></div>
    </div>
</div>

@push('styles')
<style>
    .xlsx-preview-table {
        width: 100%;
        border-collapse: collapse;
    }
    .xlsx-preview-table th,
    .xlsx-preview-table td {
        border: 1px solid #e5e7eb;
        padding: 0.75rem;
        text-align: left;
        vertical-align: top;
        font-size: 0.875rem;
        color: #374151;
    }
    .xlsx-preview-table th {
        background-color: #f9fafb;
        font-weight: 600;
        color: #111827;
    }
    .xlsx-preview-sheet {
        margin-top: 1.5rem;
    }
    .xlsx-preview-sheet-title {
        margin-bottom: 0.75rem;
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
    (function () {
        const fileUrl = '{{ $fileUrl }}';
        const preview = document.getElementById('preview');

        function buildTable(sheetName, rows) {
            let html = '<div class="xlsx-preview-sheet">';
            html += '<div class="xlsx-preview-sheet-title">' + sheetName + '</div>';
            html += '<div class="overflow-auto rounded-lg border border-gray-200">';
            html += '<table class="xlsx-preview-table">';

            rows.forEach((row, rowIndex) => {
                html += '<tr>';
                row.forEach(cell => {
                    const value = cell !== undefined && cell !== null ? String(cell) : '';
                    if (rowIndex === 0) {
                        html += '<th>' + value + '</th>';
                    } else {
                        html += '<td>' + value + '</td>';
                    }
                });
                html += '</tr>';
            });

            html += '</table>';
            html += '</div></div>';
            return html;
        }

        function renderWorkbook(workbook) {
            let html = '';
            workbook.SheetNames.forEach(name => {
                const sheet = workbook.Sheets[name];
                const rows = XLSX.utils.sheet_to_json(sheet, { header: 1, blankrows: true });
                if (rows.length === 0) {
                    html += '<div class="xlsx-preview-sheet"><div class="xlsx-preview-sheet-title">' + name + '</div><p class="text-gray-500">Sheet kosong.</p></div>';
                } else {
                    html += buildTable(name, rows);
                }
            });
            preview.innerHTML = html;
        }

        fetch(fileUrl)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.arrayBuffer();
            })
            .then(data => {
                const workbook = XLSX.read(data, { type: 'array' });
                renderWorkbook(workbook);
            })
            .catch(err => {
                preview.innerHTML = '<p class="text-red-500">Gagal memuat file. Silakan coba Download Excel atau Buka Excel Asli.</p>';
                console.error(err);
            });
    })();
</script>
@endpush
@endsection