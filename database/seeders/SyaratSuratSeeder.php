<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\SyaratSurat;
use Illuminate\Database\Seeder;

class SyaratSuratSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Syarat untuk Surat Pengantar SKCK
        $suratSKCK = JenisSurat::where('nama_surat', 'Surat Pengantar SKCK')->first();
        if ($suratSKCK) {
            SyaratSurat::create(['jenis_surat_id' => $suratSKCK->id, 'syarat' => 'Fotokopi KTP']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKCK->id, 'syarat' => 'Fotokopi Kartu Keluarga (KK)']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKCK->id, 'syarat' => 'Fotokopi Akta Kelahiran']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKCK->id, 'syarat' => 'Ijazah Terakhir']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKCK->id, 'syarat' => 'Pas Foto Berwarna ukuran 4x6 cm']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKCK->id, 'syarat' => 'Surat Pengantar dari RT/RW']);
        }

        // 2. Syarat untuk Surat Keterangan Usaha
        $suratUsaha = JenisSurat::where('nama_surat', 'Surat Keterangan Usaha')->first();
        if ($suratUsaha) {
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Surat Pengantar dari RT dan RW']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Fotokopi KTP']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Fotokopi Kartu Keluarga (KK)']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Nomor Pokok Wajib Pajak (NPWP)']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Surat Permohonan Bermaterai']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Foto Lokasi Usaha']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Surat Pernyataan']);
            SyaratSurat::create(['jenis_surat_id' => $suratUsaha->id, 'syarat' => 'Surat Kuasa (Jika Diwakilkan)']);
        }

        // 3. Syarat untuk Surat Keterangan Ahli Waris
        $suratAhliWaris = JenisSurat::where('nama_surat', 'Surat Keterangan Ahli Waris')->first();
        if ($suratAhliWaris) {
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Surat Pengantar dari RT dan RW setempat']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi KTP Pewaris']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi KK Pewaris']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi Akta Kematian atau Surat Keterangan Kematian']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi Akta Nikah Pewaris (jika menikah)']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi Akta Cerai Pewaris (jika bercerai)']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi KTP seluruh ahli waris']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi KK seluruh ahli waris']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi Akta Kelahiran seluruh ahli waris']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi Akta Nikah (jika ahli waris sudah menikah)']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi dokumen aset yang diwariskan']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Surat Pernyataan bermaterai']);
            SyaratSurat::create(['jenis_surat_id' => $suratAhliWaris->id, 'syarat' => 'Fotokopi KTP 2 orang saksi']);
        }

        // 4. Syarat untuk Surat Keterangan Domisili
        $suratDomisili = JenisSurat::where('nama_surat', 'Surat Keterangan Domisili')->first();
        if ($suratDomisili) {
            SyaratSurat::create(['jenis_surat_id' => $suratDomisili->id, 'syarat' => 'Surat pengantar dari RT/RW']);
            SyaratSurat::create(['jenis_surat_id' => $suratDomisili->id, 'syarat' => 'Fotokopi KTP']);
            SyaratSurat::create(['jenis_surat_id' => $suratDomisili->id, 'syarat' => 'Fotokopi Kartu Keluarga (KK)']);
            SyaratSurat::create(['jenis_surat_id' => $suratDomisili->id, 'syarat' => 'Formulir permohonan']);
            SyaratSurat::create(['jenis_surat_id' => $suratDomisili->id, 'syarat' => 'Surat keterangan domisili daerah asal (jika pindahan)']);
        }

        // 5. Syarat untuk Surat Keterangan Tidak Mampu (SKTM)
        $suratSKTM = JenisSurat::where('nama_surat', 'Surat Keterangan Tidak Mampu (SKTM)')->first();
        if ($suratSKTM) {
            SyaratSurat::create(['jenis_surat_id' => $suratSKTM->id, 'syarat' => 'Surat Pengantar dari RT/RW']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKTM->id, 'syarat' => 'Fotokopi e-KTP pemohon']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKTM->id, 'syarat' => 'Fotokopi Kartu Keluarga (KK) pemohon']);
            SyaratSurat::create(['jenis_surat_id' => $suratSKTM->id, 'syarat' => 'Surat Pernyataan Tidak Mampu']);
        }

        // 6. Syarat untuk Surat Pengantar Nikah
        $suratNikah = JenisSurat::where('nama_surat', 'Surat Pengantar Nikah')->first();
        if ($suratNikah) {
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Surat Pengantar dari RT/RW']);
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Fotokopi KTP calon pengantin']);
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Fotokopi KK calon pengantin']);
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Fotokopi Akta Kelahiran atau Ijazah Terakhir']);
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Pas Foto']);
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Surat Pernyataan Belum Menikah']);
            SyaratSurat::create(['jenis_surat_id' => $suratNikah->id, 'syarat' => 'Surat-surat Khusus (dispensasi nikah dll)']);
        }

        // 7. Syarat untuk Surat Keterangan Kelahiran
        $suratKelahiran = JenisSurat::where('nama_surat', 'Surat Keterangan Kelahiran')->first();
        if ($suratKelahiran) {
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Surat Keterangan Kelahiran dari bidan/dokter']);
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Fotokopi Kartu Keluarga (KK) orang tua']);
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Fotokopi KTP orang tua']);
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Fotokopi buku nikah atau akta perkawinan orang tua']);
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Fotokopi KTP 2 orang saksi']);
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Formulir permohonan akta kelahiran']);
            SyaratSurat::create(['jenis_surat_id' => $suratKelahiran->id, 'syarat' => 'Surat pengantar dari RT/RW (jika diperlukan)']);
        }

        // 8. Syarat untuk Surat Keterangan Kematian
        $suratKematian = JenisSurat::where('nama_surat', 'Surat Keterangan Kematian')->first();
        if ($suratKematian) {
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Surat Keterangan Kematian dari dokter/kelurahan']);
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Kartu Keluarga (KK) almarhum']);
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Fotokopi KTP almarhum']);
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Fotokopi KTP pelapor']);
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Fotokopi KTP 2 orang saksi']);
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Fotokopi Akta Kelahiran almarhum']);
            SyaratSurat::create(['jenis_surat_id' => $suratKematian->id, 'syarat' => 'Fotokopi Akta Perkawinan almarhum (jika menikah)']);
        }

        // 9. Syarat untuk Surat Keterangan Berkelakuan Baik
        $suratBerkelakuanBaik = JenisSurat::where('nama_surat', 'Surat Keterangan Berkelakuan Baik')->first();
        if ($suratBerkelakuanBaik) {
            SyaratSurat::create(['jenis_surat_id' => $suratBerkelakuanBaik->id, 'syarat' => 'Surat Pengantar dari RT/RW']);
            SyaratSurat::create(['jenis_surat_id' => $suratBerkelakuanBaik->id, 'syarat' => 'Fotokopi KTP']);
            SyaratSurat::create(['jenis_surat_id' => $suratBerkelakuanBaik->id, 'syarat' => 'Fotokopi Kartu Keluarga (KK)']);
            SyaratSurat::create(['jenis_surat_id' => $suratBerkelakuanBaik->id, 'syarat' => 'Pas Foto terbaru']);
        }

        // 10. Syarat untuk Surat Pengantar Pembuatan KK
        $suratPengantarKK = JenisSurat::where('nama_surat', 'Surat Pengantar Pembuatan KK')->first();
        if ($suratPengantarKK) {
            SyaratSurat::create(['jenis_surat_id' => $suratPengantarKK->id, 'syarat' => 'Surat Pengantar dari RT/RW']);
            SyaratSurat::create(['jenis_surat_id' => $suratPengantarKK->id, 'syarat' => 'Fotokopi KTP seluruh anggota keluarga']);
            SyaratSurat::create(['jenis_surat_id' => $suratPengantarKK->id, 'syarat' => 'Fotokopi Akta Kelahiran seluruh anggota keluarga']);
            SyaratSurat::create(['jenis_surat_id' => $suratPengantarKK->id, 'syarat' => 'Fotokopi buku nikah/akta perkawinan']);
            SyaratSurat::create(['jenis_surat_id' => $suratPengantarKK->id, 'syarat' => 'KK lama (jika ada/perubahan)']);
        }
    }
}

