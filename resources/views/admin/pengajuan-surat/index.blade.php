@extends('layouts.admin')
@section('title', 'Pengajuan Surat - Admin Panel')
@section('header-title', 'Verifikasi Pengajuan Surat')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b">
        <h3 class="font-semibold text-gray-800">Daftar Pengajuan Surat</h3>
    </div>
    
    <div class="p-6">
        <div class="mb-4">
            <form method="GET" action="" class="flex gap-2 items-center">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, NIK, atau jenis surat" class="border rounded px-3 py-2 w-full" />
                <select name="status" class="border rounded px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded">Cari</button>
                <a href="{{ route('admin.pengajuan-surat.index') }}" class="text-sm text-gray-600">Reset</a>
            </form>
        </div>
        <div class="table-responsive">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Surat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pengajuan as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-mono text-gray-900">{{ $item->kode_pengajuan }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $item->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item->jenisSurat->nama_surat }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $item->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $item->status == 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $item->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $item->status == 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->tanggal_pengajuan->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('admin.pengajuan-surat.show', $item) }}" class="text-teal-600 hover:text-teal-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-file-alt text-4xl mb-2 block"></i>
                            Belum ada pengajuan surat
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengajuan->links() }}
    </div>
</div>
@endsection