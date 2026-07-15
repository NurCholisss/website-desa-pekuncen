<nav x-data="{ isOpen: false, scrolled: false, profilOpen: false }" 
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
     :class="{'bg-white/90 backdrop-blur-md shadow-lg': scrolled, 'bg-white shadow-md': !scrolled}"
     class="sticky top-0 z-50 transition-all duration-300">
    <div class="container-custom">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-r from-teal-600 to-blue-600 rounded-xl flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                    <i class="fas fa-landmark text-white text-xl"></i>
                </div>
                <div class="hidden sm:block">
                    <span class="font-bold text-xl text-gray-800">Desa Pekuncen</span>
                    <span class="text-xs text-gray-500 block -mt-1">Kecamatan Kroya - Kabupaten Cilacap</span>
                </div>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('home') ? 'text-teal-600 border-b-2 border-teal-600' : '' }}">Beranda</a>
                
                <!-- Dropdown Profil Desa -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center space-x-1 text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('sejarah') || request()->routeIs('visi-misi') || request()->routeIs('perangkat-desa') ? 'text-teal-600' : '' }}">
                        <span>Profil Desa</span>
                        <i class="fas fa-chevron-down text-xs" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-lg overflow-hidden z-50">
                        <a href="{{ route('profil.sejarah') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition">
                            <i class="fas fa-history w-5 text-teal-500 mr-3"></i>
                            <span>Sejarah Desa</span>
                        </a>
                        <a href="{{ route('profil.visi-misi') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition">
                            <i class="fas fa-bullseye w-5 text-teal-500 mr-3"></i>
                            <span>Visi & Misi</span>
                        </a>
                        <a href="{{ route('profil.geografis') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition">
                            <i class="fas fa-map-marked-alt w-5 text-teal-500 mr-3"></i>
                            <span>Kondisi Geografis</span>
                        </a>
                        <a href="{{ route('profil.perangkat-desa') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition">
                            <i class="fas fa-users w-5 text-teal-500 mr-3"></i>
                            <span>Perangkat Desa</span>
                        </a>
                    </div>
                </div>
                
                <a href="{{ route('berita.index') }}" class="text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('berita.*') ? 'text-teal-600 border-b-2 border-teal-600' : '' }}">Berita</a>
                <a href="{{ route('galeri.index') }}" class="text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('galeri.*') ? 'text-teal-600 border-b-2 border-teal-600' : '' }}">Galeri</a>
                <a href="{{ route('umkm.index') }}" class="text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('umkm.*') ? 'text-teal-600 border-b-2 border-teal-600' : '' }}">UMKM</a>
                <a href="{{ route('anggaran.index') }}" class="text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('anggaran.*') ? 'text-teal-600 border-b-2 border-teal-600' : '' }}">APBDes</a>
                <a href="{{ route('layanan') }}" class="text-gray-700 hover:text-teal-600 transition font-medium {{ request()->routeIs('layanan') ? 'text-teal-600 border-b-2 border-teal-600' : '' }}">Layanan</a>
            </div>
            
            <!-- Auth Buttons -->
            <div class="hidden lg:flex items-center space-x-3">
                @guest
                    <a href="{{ route('login') }}" class="px-5 py-2 text-teal-600 font-semibold hover:bg-teal-50 rounded-lg transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-semibold rounded-lg hover:from-teal-700 hover:to-blue-700 transition shadow-md">
                        <i class="fas fa-user-plus mr-2"></i>Daftar
                    </a>
                @else
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}" class="px-5 py-2 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-semibold rounded-lg hover:from-teal-700 hover:to-blue-700 transition shadow-md">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                @endguest
            </div>
            
            <!-- Mobile Menu Button -->
            <button @click="isOpen = !isOpen" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                <i class="fas fa-bars text-2xl text-gray-600"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="isOpen" x-transition.duration.300ms class="lg:hidden py-4 border-t">
            <div class="flex flex-col space-y-2">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">Beranda</a>
                
                <!-- Mobile Dropdown Profil -->
                <div x-data="{ profilOpen: false }">
                    <button @click="profilOpen = !profilOpen" class="w-full flex items-center justify-between px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">
                        <span>Profil Desa</span>
                        <i class="fas fa-chevron-down text-xs" :class="{'rotate-180': profilOpen}"></i>
                    </button>
                    <div x-show="profilOpen" x-collapse class="ml-4 space-y-1">
                        <a href="{{ route('profil.sejarah') }}" class="block px-4 py-2 text-gray-600 hover:text-teal-600 rounded-lg">Sejarah Desa</a>
                        <a href="{{ route('profil.visi-misi') }}" class="block px-4 py-2 text-gray-600 hover:text-teal-600 rounded-lg">Visi & Misi</a>
                        <a href="{{ route('profil.geografis') }}" class="block px-4 py-2 text-gray-600 hover:text-teal-600 rounded-lg">Kondisi Geografis</a>
                        <a href="{{ route('profil.perangkat-desa') }}" class="block px-4 py-2 text-gray-600 hover:text-teal-600 rounded-lg">Perangkat Desa</a>
                    </div>
                </div>
                
                <a href="{{ route('berita.index') }}" class="px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">Berita</a>
                <a href="{{ route('galeri.index') }}" class="px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">Galeri</a>
                <a href="{{ route('umkm.index') }}" class="px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">UMKM</a>
                <a href="{{ route('anggaran.index') }}" class="px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">APBDes</a>
                <a href="{{ route('layanan') }}" class="px-4 py-2 rounded-lg hover:bg-teal-50 transition font-medium">Layanan</a>
                
                <div class="pt-3 space-y-2">
                    @guest
                        <a href="{{ route('login') }}" class="block text-center px-4 py-2 text-teal-600 border border-teal-600 rounded-lg hover:bg-teal-50 transition">Login</a>
                        <a href="{{ route('register') }}" class="block text-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">Daftar</a>
                    @else
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}" class="block text-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</nav>