@extends('layouts.app')

@section('title', 'Visi & Misi - Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container-custom">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">Visi & Misi</span>
            </nav>
            
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-600 to-blue-600 p-8 text-white">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-bullseye text-white text-3xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">Visi & Misi</h1>
                                <p class="text-teal-100 mt-1">Arah dan tujuan pembangunan Desa Pekuncen</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <!-- Visi -->
                        <div class="mb-10">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center mr-3">
                                    <i class="fas fa-eye text-teal-600 text-xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800">Visi Desa Pekuncen</h2>
                            </div>
                            <div class="bg-gradient-to-r from-teal-50 to-blue-50 rounded-xl p-6 border-l-4 border-teal-500">
                                <p class="text-gray-700 text-lg leading-relaxed italic text-center">
                                    "Terwujudnya Desa Pekuncen yang Maju, Mandiri, Berbudaya, dan Berkeadilan"
                                </p>
                            </div>
                        </div>
                        
                        <!-- Misi -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-3">
                                    <i class="fas fa-check-double text-blue-600 text-xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800">Misi Desa Pekuncen</h2>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-xl transition">
                                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <span class="text-white text-sm font-bold">1</span>
                                    </div>
                                    <p class="text-gray-700">Meningkatkan kualitas pelayanan publik yang transparan, akuntabel, dan berbasis teknologi informasi.</p>
                                </div>
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-xl transition">
                                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <span class="text-white text-sm font-bold">2</span>
                                    </div>
                                    <p class="text-gray-700">Mengembangkan potensi desa di bidang pertanian, pariwisata, dan UMKM untuk meningkatkan kesejahteraan masyarakat.</p>
                                </div>
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-xl transition">
                                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <span class="text-white text-sm font-bold">3</span>
                                    </div>
                                    <p class="text-gray-700">Membangun infrastruktur desa yang merata, berkualitas, dan berkelanjutan.</p>
                                </div>
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-xl transition">
                                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <span class="text-white text-sm font-bold">4</span>
                                    </div>
                                    <p class="text-gray-700">Meningkatkan kualitas sumber daya manusia melalui pendidikan, pelatihan, dan pemberdayaan masyarakat.</p>
                                </div>
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-xl transition">
                                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <span class="text-white text-sm font-bold">5</span>
                                    </div>
                                    <p class="text-gray-700">Melestarikan budaya dan kearifan lokal serta menjaga kerukunan antar warga.</p>
                                </div>
                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-xl transition">
                                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <span class="text-white text-sm font-bold">6</span>
                                    </div>
                                    <p class="text-gray-700">Mewujudkan tata kelola pemerintahan desa yang bersih, bebas korupsi, dan berpihak pada masyarakat.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tujuan Strategis -->
                        <div class="mt-10 bg-gradient-to-r from-teal-600 to-blue-600 rounded-xl p-6 text-white">
                            <h3 class="text-lg font-bold mb-3 text-center">Tujuan Strategis Pembangunan Desa</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold mb-1">2025</div>
                                    <p class="text-xs text-teal-100">Target RPJMDes Tahap I</p>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold mb-1">2027</div>
                                    <p class="text-xs text-teal-100">Target RPJMDes Tahap II</p>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold mb-1">2029</div>
                                    <p class="text-xs text-teal-100">Target RPJMDes Tahap III</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection