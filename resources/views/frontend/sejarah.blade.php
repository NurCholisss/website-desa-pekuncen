@extends('layouts.app')

@section('title', 'Sejarah Desa - Desa Pekuncen')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-teal-600">Beranda</a>
            <i class="fas fa-chevron-right mx-2 text-xs"></i>
            <a href="#" class="hover:text-teal-600">Profil Desa</a>
            <i class="fas fa-chevron-right mx-2 text-xs"></i>
            <span class="text-gray-800">Sejarah Desa</span>
        </nav>

        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Sejarah Desa Pekuncen</h1>
                <p class="text-gray-600">Mengenal asal-usul dan perjalanan sejarah Desa Pekuncen</p>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-3 rounded-full"></div>
            </div>

            <!-- Artikel Sejarah Lengkap -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Hero Image Section -->
                <div class="relative h-56 md:h-64 bg-gradient-to-r from-teal-700 to-blue-700">
                    <div class="absolute inset-0 bg-black/30"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center text-white">
                            <i class="fas fa-landmark text-5xl mb-3 opacity-80"></i>
                            <p class="text-lg font-semibold">Desa Pekuncen - Kecamatan Kroya, Kabupaten Cilacap</p>
                        </div>
                    </div>
                </div>

                <!-- Artikel -->
                <div class="p-6 md:p-8">
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Desa Pekuncen terletak di Kecamatan Kroya, Kabupaten Cilacap. Desa Pekuncen terbagi atas 6 Grumbul/ Dusun, yaitu Grumbul Gandaria, Kepungla, Putan, Medang, Kemuning, dan Kubangwungu. Desa Pekuncen mempunyai arti yaitu pepek kunci ning diwancen atau disebut juga desa kunci/ desa yang mengunci Raden Adipati Mangkuprojo. Tadinya disebut dengan Pekunci namun lama kelamaan disebut dengan Desa Pekuncen. Tokoh yang sangat berperan dalam Desa Pekuncen adalah Raden Adipati Mangkuprojo.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Raden Adipati Mangkuprojo berasal dari Keraton Solo. Setelah sepeninggal kakanya sebagai raja di Keraton Solo, Raden Adipati Mangkuprojo berniat ingin menggantikan posisi kakanya yang sudah meninggal di Keraton Solo. Namun berhubung karena anak laki-laki dari kakanya itu sudah besar sehingga anak laki-lakinyalah yang menggantikan posisi di Keraton Solo, sehingga Raden Adipati Mangkuprojo kecewa. Sejak kejadian itu Raden Adipati Mangkuprojo jadi sering ikut menggembala wedus gembel  dengan teman-temannya. Namun Raden Adipati Mangkuprojo bermain-main dengan pusaka kerajaan yang dibawanya, dan menaruh pusakanya di leher seseorang hingga meninggal karena begitu saktinya pusaka itu. Sehingga orang tua korban itu tidak terima dan melapor ke Ratu di Keraton Solo, namun Ratu bingung karena Raden Adipati Mangkuprojo merupakan pamannya. Sang Ratu berbicara “Kalau dihukum gantung, Raden Adipati adalah pamannya, tetapi kalau tidak dihukum gantung Raden Adipati sudah bersalah”. Kemudian ratu mendengar tentang alas Sigandaria paling gawat liwat-liwat dan berniat ingin membuang Raden Adipati Mangkuprojo kesana.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Akhirnya Raden Adipati Mangkuprojo dibuang ke Alas Gandaria dengan dibawakan sebuah bedug, sebagai penanda kalau bedug itu tidak berbunyi berarti Raden Adipati Mangkuprojo sudah meninggal. Tetapi bedug itu selalu berbunyi kencang setiap hari jumat yang menandakan Raden Adipati Mangkuprojo masih hidup. Sampai beberapa tahun, bedug itu masih tetap berbunyi terus. Sebenarnya Raden Adipati Mangkuprojo  mau dibunuh, tetapi tidak dibunuh melalui manusia melainkan dibunuh melalui mahluk halus (Jin dan Dedemit). Namun semua mahluk halus yang mau membunuh Raden Adipati Mangkuprojo itu tunduk kepada Raden Adipati Mangkuprojo. Karena semua mahluk halus itu tahu kalau Raden Adipati Mangkuprojo itu adalah seorang putraning ratu, sebab sudah tertulis “Nang Senjabaning Daging Nang Sajroning Kulit”. Hingga seekor ular yang sebesar pohon kelapapun tunduk ke Raden Adipati Mangkuprojo, sehingga tempat itu dinamakan Dusun Kepungla karena pada waktu itu Raden Adipati Mangkuprojo dikepung oleh ular besar.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Namun karena di Gandaria kurang ampuh dan semua mahluk halus itu tunduk dan tidak ada yang berani kepada Raden Adipati Mangkuprojo, sehingga Gandaria disetrakan dan Raden Adipati Mangkuprojo dipindah ke Pesetran untuk menyetrakan Raden Adipati. Namun di Pesetranpun tidak ada yang berani mengganggu Raden Adipati Mangkuprojo, karena beliau adalah putraning ratu/ titeling ratu.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Kemudian ada kabar bahwa Keraton Solo akan melurug, dan Ratu menyuruh kepada seorang patih untuk datang ke Desa Gandaria, untuk membawa pulang Paman Raden Adipati Mangkuprojo. Namun karena patih itu seorang yang tuli, sehingga patih salah menangkap tugas yang diberikan oleh Sang Ratu. Sesampainya di Gandaria, patih berencana akan membunuh Raden Adipati Mangkuprojo. Namun Raden Adipati Mangkuprojo sudah di Pesetran, sehingga patih menyusul ke Pestran. Setelah bertemu dengan Raden Adipati Mangkuprojo, patih bilang kalau diutus oleh Kanjeng Ratu untuk membawa pulang Raden Adipati Mangkuprojo. Akhirnya mereka pun bergegas untuk pulang ke Keraton Solo, namun ditengah perjalanan pulang, patih langsung memukuli dan membacok dengan Gaman/ Sabit/ Benda Tajam.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Selama satu minggu Raden Adipati Mangkuprojo dipukuli dan dibacok dengan Gaman, namun Raden Adipati Mangkuprojo tidak mempan dipukuli dengan Gaman. Tetapi Raden Adipati Mangkuprojo tahu kalau dia pantas mati karena dia telah berbuat salah, seehingga Raden Adipati Mangkuprojo memberitahu kepada patih tentang kelemahannya. Raden Adipati Mangkuprojo bilang kepada patih, “ kalau dibunuh dengan gaman dan benda tajam lainnya, itu tidak akan mempan”. Kemudian patih disuruh mencari lawewenang/ seutas benang untuk mengikat Raden Adipati Mangkuprojo. Setelah diikat dengan benang, Raden Adipati Mangkuprojo akhirnya meninggal. Namun sayangnya tidak cuma Raden Adipati Mangkuprojo saja yang dibunuh, melainkan seluruh keluarganya dibunuh oleh patih. Sehingga terjadi banjir darah pembantaian Raden Adipati Mangkuprojo dan keluarganya di petilasan. Raden Adipati Mangkuprojo dibunuh pada hari Selasa Kliwon dan dikubur dihari Senin Manis.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Setelah kematian Raden Adipati Mangkuprojo, selama beberapa hari sebelum dikubur jasad dari Raden Adipati Mangkuprojo dirawat rutin oleh penduduk Desa Pekuncen, sambil menunggu ada utusan yang datang dari Kasultanan Solo untuk melihat keadaan jasad Raden Adipati Mangkuprojo. Selang beberapa hari, Kanjeng Ratu Kasultanan Solo akhirnya datang ke Desa Pekuncen untuk melihat keadaan Raden Adipati Mangkuprojo. Setelah beliau melihat keadaan Raden Adipati Mangkuprojo, Ratu sangat berterima kasih kepada seluruh penduduk Desa Pekuncen karena sudah merawat dengan baik jasad Raden Adipati Mangkuprojo. Kemudian Ratu meminta kepada salah satu kesepuhan/ perwakilan dari penduduk Gandaria agar ikut ke Keraton Solo.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Dan akhirnya salah seorang perwakilan dari penduduk Gandaria ikut ke Keraton Solo, yaitu Malangwitana. Disana dia diberi kekancingan dan sebuah surat oleh Kanjeng Ratu untuk menjadi seorang kunci di Desa Pekuncen yang bertugas mengunci Raden Adipati Mangkuprojo, yang akan menguasai Desa Pekuncen dan diberi wewenang sebagai Ratu Sakyubing Banyu. Ditengah perjalanan pulang, dia bertemu dengan seorang yang sakti, yang berasal dari Yogyakarta. Karena Malangwitana tidak bisa membaca isi surat yang diberi oleh Kanjeng Ratu, maka surat itu dibacakan oleh orang sakti dan pintar itu, dan surat itu berbunyi, “ Sing sinten mawon mbeta surat niki, niku kanggo liru Raden Adipati kenang pidono sekang Solo ”.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Setelah tahu isi surat itu yang sebenarnya, Malangwitana langsung melempar surat itu dan lari pulang karena ketakutan. Namun surat itu kemudian diambil oleh orang yang sakti dan pintar itu, kemudian dia mendatangi Desa Pekuncen dan memberitahukan kalau Dia adalah utusan dari Kanjeng Ratu Solo yang akan menguasai Desa Pekuncen sebagai kuncen yang mengunci Raden Adipati Mangkuprojo. Sehingga semua penduduk Desa Pekuncen percaya dan langsung tunduk kepadanya.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Setelah 4 bulan, kemudian Kanjeng Ratu datang ke Desa Pekuncen untuk melihat apakah amanatnya telah dijalankan dengan baik. Namun setelah tiba di Desa Pekuncen, Kanjeng Ratu kaget dan heran, mengapa bukan orang yang dia suruh dahulu yang menjadi kuncen di Desa Pekuncen, melainkan orang lain yang menjadi kuncen di desa ini. Kanjeng Ratu tetap kukuh pada pendiriannya, bahwa yang menjadi kuncen tersebut adalah bukan orang yang dia suruh dahulu, namun Kanjeng Ratu kalah bukti dari orang tersebut. Sehingga semua penduduk tidak percaya pada Kanjeng Ratu.
                        </p>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Kemudian Kanjeng Ratu memberikan suatu pitutur kepada penduduk Desa Pekuncen, bahwa di masa yang akan datang, yang kelak akan memimpin Desa Pekuncen itu bukan orang asli dari Desa Pekuncen itu sendiri, melainkan orang dari daerah lain. Dan hal itu akhirnya terbukti dengan yang memimpin Desa Pekuncen adalah bukan orang asli dari Desa Pekuncen. Terbukti dari beberapa Demang dan yang kemudian diganti dengan Lurah
                        </p>

                        <div class="mt-10 bg-white shadow-sm rounded-2xl border border-gray-200 p-6">
                            <div class="flex items-center justify-between mb-5">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-800">Daftar Kepala Desa Pekuncen</h2>
                                    <p class="text-gray-500">Riwayat jabatan kepala desa sejak periode awal hingga sekarang.</p>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-teal-100 text-teal-700 text-sm font-semibold">Sejarah Kepemimpinan</span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white text-sm text-left text-gray-700">
                                    <thead class="bg-teal-50 text-gray-700 uppercase text-xs tracking-wider">
                                        <tr>
                                            <th class="px-4 py-3">No.</th>
                                            <th class="px-4 py-3">Nama</th>
                                            <th class="px-4 py-3">Jabatan</th>
                                            <th class="px-4 py-3">Masa Jabatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">1</td>
                                            <td class="px-4 py-3">Sandihardja</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">1945 – 1980</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">2</td>
                                            <td class="px-4 py-3">Suparto</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">1980 – 1986</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">3</td>
                                            <td class="px-4 py-3">Radun Sastromiharjo</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">1986 – 1994</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">4</td>
                                            <td class="px-4 py-3">Salam</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">1994 – 1997</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">5</td>
                                            <td class="px-4 py-3">Achmad Khaerudin</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">1997 – 1999</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">6</td>
                                            <td class="px-4 py-3">Djuri Khoerudin</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">1999 – 2000</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">7</td>
                                            <td class="px-4 py-3">Warsono Hadi Susanto</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">2000 – 2001</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">8</td>
                                            <td class="px-4 py-3">Djuri Khoerudin</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">2001 – 2002</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">9</td>
                                            <td class="px-4 py-3">Cipto Prayitno Yudo</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">2002 – 2007</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">10</td>
                                            <td class="px-4 py-3">Sadam</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">2007 – 2008</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">11</td>
                                            <td class="px-4 py-3">Dwi Ani</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">2008 – 2014</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">12</td>
                                            <td class="px-4 py-3">Irfan Sidqon, S.E.</td>
                                            <td class="px-4 py-3">PJ Kepala Desa</td>
                                            <td class="px-4 py-3">2014 – 2016</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">13</td>
                                            <td class="px-4 py-3">Sadam</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">2016 – 2022</td>
                                        </tr>
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3">14</td>
                                            <td class="px-4 py-3">Laidi, S.Pd.</td>
                                            <td class="px-4 py-3">Kepala Desa</td>
                                            <td class="px-4 py-3">2022 – -</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Sampai sekarang penduduk Desa Pekuncen masih mempercayai hal tersebut. Selain itu penduduk Desa Pekuncen juga masih merawat dengan baik petilasan/ makam Raden Adipati Mangkuprojo. Di Desa Pekuncen mayoritas penduduknya masih menganut kepercayaan Kejawen/ HPK, mereka juga masih menjalankan suatu tradisi rutin tiap tahun atau juga yang disebut dengan Perlon, yang dilaksanakan di Petilasan Raden Adipati Mangkuprojo/ sering disebut juga Petilasan Jero Tengah.
                        </p>
                    </div>

                    <!-- Footer Info -->
                    <div class="mt-8 pt-6 border-t">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <i class="fas fa-map-marker-alt text-teal-500"></i>
                                <span>Kecamatan Kroya, Kabupaten Cilacap</span>
                            </div>
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <i class="fas fa-calendar-alt text-teal-500"></i>
                                <span>Tradisi Perlon di Petilasan Jero Tengah</span>
                            </div>
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <i class="fas fa-users text-teal-500"></i>
                                <span>5 Grumbul: Gandaria, Kepungla, Pakhutan, Simedang, Kubangwungu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection