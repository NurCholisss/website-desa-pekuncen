<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat - {{ $pengajuanSurat->kode_pengajuan }}</title>
    <style>
        @media print {
            body { margin: 0; padding: 20px; }
            .no-print { display: none; }
            .page-break { page-break-before: always; }
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.6;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        
        .title {
            text-align: center;
            margin: 30px 0;
        }
        
        .title h3 {
            text-decoration: underline;
            margin-bottom: 5px;
        }
        
        .content {
            margin: 30px 0;
        }
        
        .info-table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        
        .info-table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        
        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
        }
        
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        button {
            margin: 20px;
            padding: 10px 20px;
            background: #0D9488;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        button:hover {
            background: #0f766e;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center;">
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()">✖️ Tutup</button>
    </div>
    
    <div class="header">
        <h1>PEMERINTAH KABUPATEN Cilacap</h1>
        <h2>KECAMATAN Kroya</h2>
        <h2>DESA PEKUNCEN</h2>
        <p>Jl. Mataram No. 365, Kroya, Cilacap, Jawa Tengah 53282</p>
    </div>
    
    <div class="title">
        <h3>SURAT KETERANGAN</h3>
        <p>Nomor: {{ $pengajuanSurat->kode_pengajuan }}/{{ date('Y') }}</p>
    </div>
    
    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala Desa Pekuncen, Kecamatan Pekuncen, Kabupaten Banyumas, dengan ini menerangkan bahwa:</p>
        
        <table class="info-table">
            <tr>
                <td>Nama Lengkap</td>
                <td>: {{ $pengajuanSurat->user->name }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>: {{ $pengajuanSurat->user->nik ?: '-' }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>: -</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: -</td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>: -</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ $pengajuanSurat->user->alamat ?: '-' }}</td>
            </tr>
        </table>
        
        <p>Berdasarkan surat pengajuan nomor {{ $pengajuanSurat->kode_pengajuan }} tanggal {{ $pengajuanSurat->tanggal_pengajuan->format('d F Y') }}, dengan ini menerangkan bahwa yang bersangkutan adalah benar penduduk Desa Pekuncen.</p>
        
        <p>Surat keterangan ini dibuat untuk memenuhi persyaratan {{ $pengajuanSurat->jenisSurat->nama_surat }}.</p>
        
        <p>Demikian surat keterangan ini dibuat dengan sebenarnya dan untuk dipergunakan sebagaimana mestinya.</p>
    </div>
    
    <div class="signature">
        <p>Pekuncen, {{ date('d F Y') }}</p>
        <p>Kepala Desa Pekuncen</p>
        <br><br><br>
        <p><u><strong>Slamet Riyadi, S.Sos</strong></u></p>
        <p>NIP. -</p>
    </div>
    
    <div class="footer">
        <p>Dokumen ini dicetak secara elektronik dan tidak memerlukan tanda tangan basah</p>
        <p>Kode Verifikasi: {{ $pengajuanSurat->kode_pengajuan }}</p>
    </div>
</body>
</html>