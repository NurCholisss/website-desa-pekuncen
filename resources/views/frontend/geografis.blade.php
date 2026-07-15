@extends('layouts.app')

@section('title', 'Kondisi Geografis - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container-custom">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Kondisi Geografis</span>
            </nav>
            
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-600 to-blue-600 p-8 text-white">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt text-white text-3xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">Kondisi Geografis</h1>
                                <p class="text-teal-100 mt-1">Letak dan kondisi wilayah Desa Pekuncen</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <!-- Peta Sederhana -->
                        <div class="mb-8 bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-100">
                                <h2 class="text-lg font-semibold text-gray-800">Lokasi Desa Pekuncen</h2>
                                <p class="text-sm text-gray-500">Balai Desa Pekuncen, Kecamatan Kroya, Kabupaten Cilacap</p>
                            </div>
                            <div class="relative w-full" style="padding-top: 56.25%;">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15817.777087871407!2d109.19985443110303!3d-7.6352779210752235!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6541b854d6fbcd%3A0x282d8a408e78302c!2sBalai%20Desa%20Pekuncen!5e0!3m2!1sid!2sid!4v1784116877064!5m2!1sid!2sid" class="absolute inset-0 w-full h-full" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Informasi Umum -->
                            <div>
                                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-info-circle text-teal-500 mr-2"></i>
                                    Informasi Umum
                                </h2>
                                <div class="space-y-3">
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Luas Wilayah</span>
                                        <span class="text-gray-600">521.917 Hektar</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Banyak Dusun</span>
                                        <span class="text-gray-600">5 Dusun</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Banyak RW</span>
                                        <span class="text-gray-600">6 RW</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Banyak RT</span>
                                        <span class="text-gray-600">37 RT</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Batas Wilayah -->
                            <div>
                                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-border-all text-teal-500 mr-2"></i>
                                    Batas Wilayah
                                </h2>
                                <div class="space-y-3">
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Utara</span>
                                        <span class="text-gray-600">Desa Bajing Kulon</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Selatan</span>
                                        <span class="text-gray-600">Desa Karang Turi</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Timur</span>
                                        <span class="text-gray-600">Desa Sikampuh</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b">
                                        <span class="font-semibold text-gray-700">Barat</span>
                                        <span class="text-gray-600">Desa Kroya dan Pesanggrahan</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Karakteristik Wilayah -->
                        <div class="mt-8">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-mountain text-teal-500 mr-2"></i>
                                Karakteristik Desa Pekuncen
                            </h2>
                            <div class="grid gap-4">
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Topografi</h3>
                                    <p class="text-gray-600 leading-relaxed">Desa Pekuncen berada pada ketinggian sekitar 11 meter di atas permukaan laut dengan topografi hamparan dataran rendah. Wilayah ini relatif datar dengan kemiringan tanah sekitar 0 hingga 2 persen, sehingga cocok untuk persawahan dan permukiman.</p>
                                </div>
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Iklim</h3>
                                    <p class="text-gray-600 leading-relaxed">Desa Pekuncen beriklim tropis basah (Monsoon Tropika) dengan suhu rata-rata tahunan sekitar 26&ndash;30&deg;C. Kelembapan udara cukup tinggi dan curah hujan signifikan sepanjang tahun, dengan bulan basah lebih dominan dibandingkan bulan kering.</p>
                                </div>
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Perairan</h3>
                                    <p class="text-gray-600 leading-relaxed">Desa ini dialiri oleh beberapa jaringan sungai dan sistem irigasi teknis serta tadah hujan yang mengairi lahan persawahan. Karena berada di dataran rendah, tata air desa perlu pengelolaan baik untuk mengurangi risiko genangan saat musim hujan.</p>
                                </div>
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Flora dan Fauna</h3>
                                    <p class="text-gray-600 leading-relaxed">Vegetasi Desa Pekuncen didominasi tanaman padi, palawija, kelapa, pisang, dan berbagai jenis bambu. Fauna lokal mencakup burung-burung kecil pemakan serangga atau biji, reptil, ikan air tawar, dan amfibi yang hidup di ekosistem perairan darat dan persawahan.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Penggunaan Lahan -->
                        <div class="mt-8">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-tachometer-alt text-teal-500 mr-2"></i>
                                Penggunaan Lahan
                            </h2>
                            <div class="space-y-3">
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>Pemukiman</span>
                                        <span>30%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-teal-600 h-2 rounded-full" style="width: 15%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>Persawahan</span>
                                        <span>55%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: 55%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>Perkebunan</span>
                                        <span>5%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-yellow-600 h-2 rounded-full" style="width: 20%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>Fasilitas Umum</span>
                                        <span>10%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: 10%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection