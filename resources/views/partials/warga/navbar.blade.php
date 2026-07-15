<nav x-data="{ isOpen: false }" class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-3">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-teal-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-landmark text-white text-xl"></i>
                </div>
                <div>
                    <span class="font-bold text-gray-800">Desa Pekuncen</span>
                    <span class="text-xs text-gray-500 block">Portal Warga</span>
                </div>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-6">
                <a href="{{ route('warga.dashboard') }}" class="text-gray-600 hover:text-teal-600 transition {{ request()->routeIs('warga.dashboard') ? 'text-teal-600 font-semibold' : '' }}">
                    <i class="fas fa-home mr-1"></i> Dashboard
                </a>
                <a href="{{ route('warga.pengajuan-surat.index') }}" class="text-gray-600 hover:text-teal-600 transition {{ request()->routeIs('warga.pengajuan-surat.*') ? 'text-teal-600 font-semibold' : '' }}">
                    <i class="fas fa-file-alt mr-1"></i> Pengajuan Surat
                </a>
                <a href="{{ route('warga.pengaduan.index') }}" class="text-gray-600 hover:text-teal-600 transition {{ request()->routeIs('warga.pengaduan.*') ? 'text-teal-600 font-semibold' : '' }}">
                    <i class="fas fa-comment-dots mr-1"></i> Pengaduan
                </a>
                <a href="{{ route('warga.profil') }}" class="text-gray-600 hover:text-teal-600 transition {{ request()->routeIs('warga.profil') ? 'text-teal-600 font-semibold' : '' }}">
                    <i class="fas fa-user mr-1"></i> Profil
                </a>
                <a href="/" class="text-gray-600 hover:text-teal-600 transition">
                    <i class="fas fa-globe mr-1"></i> Lihat Website
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button @click="isOpen = !isOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                <i class="fas fa-bars text-2xl text-gray-600"></i>
            </button>
            
            <!-- User Menu (Desktop) -->
            <div class="hidden md:block relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                    <div class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <span class="hidden md:inline text-gray-700">{{ Auth::user()->name }}</span>
                    <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50">
                    <a href="{{ route('warga.profil') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profil Saya</a>
                    <hr class="my-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">Logout</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="isOpen" x-transition.duration.300ms class="md:hidden pb-4 border-t">
            <div class="flex flex-col space-y-2 pt-4">
                <a href="{{ route('warga.dashboard') }}" class="px-4 py-2 text-gray-600 hover:text-teal-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>
                <a href="{{ route('warga.pengajuan-surat.index') }}" class="px-4 py-2 text-gray-600 hover:text-teal-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fas fa-file-alt mr-2"></i> Pengajuan Surat
                </a>
                <a href="{{ route('warga.pengaduan.index') }}" class="px-4 py-2 text-gray-600 hover:text-teal-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fas fa-comment-dots mr-2"></i> Pengaduan
                </a>
                <a href="{{ route('warga.profil') }}" class="px-4 py-2 text-gray-600 hover:text-teal-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fas fa-user mr-2"></i> Profil
                </a>
                <a href="/" class="px-4 py-2 text-gray-600 hover:text-teal-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fas fa-globe mr-2"></i> Lihat Website
                </a>
                <hr class="my-2">
                <a href="{{ route('warga.profil') }}" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-user-circle mr-2"></i> Profil Saya
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>