@extends('layouts.app')

@section('title', 'Kontak - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container-custom">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Kontak</span>
            </nav>
            
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Hubungi Kami</h1>
                <p class="text-gray-600 max-w-2xl mx-auto">Kami siap melayani dan mendengar aspirasi Anda</p>
                <div class="w-24 h-1 bg-gradient-to-r from-teal-500 to-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Informasi Kontak -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-building text-teal-600 mr-3"></i>
                            Informasi Kantor Desa
                        </h3>
                        <div class="space-y-5">
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-teal-100 to-teal-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-teal-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Alamat</p>
                                    <p class="text-gray-600 text-sm">Jl. Raya Pekuncen No. 123, Kecamatan Pekuncen, Kabupaten Banyumas, Jawa Tengah 53282</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-teal-100 to-teal-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-teal-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Telepon</p>
                                    <p class="text-gray-600 text-sm">(0281) 123456</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-teal-100 to-teal-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-teal-600"></i>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-teal-100 to-teal-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-clock text-teal-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Jam Operasional</p>
                                    <p class="text-gray-600 text-sm">Senin - Jumat: 07:00 - 15:00 WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-share-alt text-teal-600 mr-3"></i>
                            Media Sosial
                        </h3>
                        <div class="flex flex-wrap gap-4">
                            <a href="#" class="group w-12 h-12 bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl flex items-center justify-center text-white hover:scale-110 transition-transform">
                                <i class="fab fa-facebook-f text-xl"></i>
                            </a>
                            <a href="#" class="group w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl flex items-center justify-center text-white hover:scale-110 transition-transform">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                            <a href="#" class="group w-12 h-12 bg-gradient-to-r from-red-600 to-red-700 rounded-xl flex items-center justify-center text-white hover:scale-110 transition-transform">
                                <i class="fab fa-youtube text-xl"></i>
                            </a>
                            <a href="#" class="group w-12 h-12 bg-gradient-to-r from-sky-500 to-sky-600 rounded-xl flex items-center justify-center text-white hover:scale-110 transition-transform">
                                <i class="fab fa-twitter text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Google Maps -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="h-full min-h-[400px]">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d988.6181954568025!2d109.214043169568!3d-7.632195899523964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6541b854d6fbcd%3A0x282d8a408e78302c!2sBalai%20Desa%20Pekuncen!5e0!3m2!1sen!2sid!4v1780991497741!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" 
                            width="100%" 
                            height="100%" 
                            style="border:0; min-height:400px;" 
                            allowfullscreen="" 
                            loading="lazy"
                            class="w-full">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection