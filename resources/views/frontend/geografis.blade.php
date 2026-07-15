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
                        <div class="mb-8 bg-gray-100 rounded-xl overflow-hidden">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126525.64011581113!2d109.123456!3d-7.456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMjcnMjQuNCJTIDEwOcKwMDcnMjAuNyJF!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid" 
                                width="100%" 
                                height="300" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy"
                                class="w-full">
                            </iframe>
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

                        <!-- Definisi Geografis -->
                        <div class="mt-8 bg-teal-50 border border-teal-100 rounded-2xl p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-globe text-teal-500 mr-2"></i>
                                Definisi Geografis
                            </h2>
                            <p class="text-gray-700 leading-relaxed">
                                Kondisi geografis adalah posisi, bentuk, dan karakteristik suatu wilayah di permukaan bumi berdasarkan kenampakan alamnya. Secara umum, geografi mencakup letak (lokasi), topografi (relief daratan), iklim, perairan, serta pengaruhnya terhadap kehidupan, aktivitas ekonomi, dan keanekaragaman flora dan fauna.
                            </p>
                        </div>

                        <!-- Karakteristik Wilayah -->
                        <div class="mt-8">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-mountain text-teal-500 mr-2"></i>
                                Karakteristik Wilayah
                            </h2>
                            <div class="grid gap-4">
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Topografi</h3>
                                    <p class="text-gray-600 leading-relaxed">Desa Pekuncen memiliki topografi berupa dataran rendah dan area bergelombang ringan. Kondisi tanah cocok untuk persawahan dan permukiman desa.</p>
                                </div>
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Iklim</h3>
                                    <p class="text-gray-600 leading-relaxed">Iklim di Desa Pekuncen bersifat tropis dengan musim hujan dan kemarau yang jelas. Curah hujan mendukung kegiatan pertanian dan pemeliharaan tanaman pangan.</p>
                                </div>
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Perairan</h3>
                                    <p class="text-gray-600 leading-relaxed">Desa ini dilintasi oleh sungai kecil dan saluran irigasi penting yang mendukung kebutuhan air untuk sawah dan kehidupan sehari-hari.</p>
                                </div>
                                <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100">
                                    <h3 class="font-semibold text-gray-800 mb-2">Flora dan Fauna</h3>
                                    <p class="text-gray-600 leading-relaxed">Vegetasi desa didominasi tanaman pertanian, perkebunan, dan pohon pelindung. Lingkungan alami juga mendukung keanekaragaman hayati lokal.</p>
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
                                        <span>15%</span>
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
                                        <span>20%</span>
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