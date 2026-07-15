<!-- Mobile Sidebar (Slide from left) -->
<aside class="mobile-sidebar bg-gray-900 text-white w-64 flex-shrink-0 z-50 overflow-y-auto fixed md:hidden left-0 top-0 h-full md:relative"
       :class="{'translate-x-0': mobileSidebarOpen, '-translate-x-full': !mobileSidebarOpen}">
    
    <div class="p-4 border-b border-gray-800 sticky top-0 bg-gray-900 z-10">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-teal-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-landmark text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg">Admin Desa</h1>
                    <p class="text-xs text-gray-400">Pekuncen</p>
                </div>
            </div>
            <button @click="mobileSidebarOpen = false" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
    </div>
    
    <nav class="p-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="{{ route('admin.berita.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.berita.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-newspaper w-5"></i>
            <span>Berita</span>
        </a>
        
        <a href="{{ route('admin.galeri.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.galeri.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-images w-5"></i>
            <span>Galeri Program</span>
        </a>
        <a href="{{ route('admin.umkm.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.umkm.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-list w-5"></i>
            <span>UMKM</span>
        </a>
        
        <div x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-envelope w-5"></i>
                    <span>Surat Menyurat</span>
                </div>
                <i class="fas fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
            </button>
            <div x-show="open" class="ml-6 mt-1 space-y-1" x-collapse>
                <a href="{{ route('admin.jenis-surat.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.jenis-surat.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition text-sm" @click="mobileSidebarOpen = false">
                    <i class="fas fa-tags w-4"></i>
                    <span>Jenis Surat</span>
                </a>
                <a href="{{ route('admin.syarat-surat.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.syarat-surat.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition text-sm" @click="mobileSidebarOpen = false">
                    <i class="fas fa-list-check w-4"></i>
                    <span>Syarat Surat</span>
                </a>
                <a href="{{ route('admin.pengajuan-surat.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.pengajuan-surat.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition text-sm" @click="mobileSidebarOpen = false">
                    <i class="fas fa-file-alt w-4"></i>
                    <span>Pengajuan Surat</span>
                </a>
            </div>
        </div>
        
        <a href="{{ route('admin.pengaduan.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pengaduan.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-comments w-5"></i>
            <span>Pengaduan</span>
        </a>
        
        <a href="{{ route('admin.anggaran.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.anggaran.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-chart-line w-5"></i>
            <span>Anggaran</span>
        </a>
        
        <a href="{{ route('admin.visi-misi.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.visi-misi.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-bullseye w-5"></i>
            <span>Visi Misi</span>
        </a>
        
        <a href="{{ route('admin.perangkat-desa.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.perangkat-desa.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-users w-5"></i>
            <span>Perangkat Desa</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition" @click="mobileSidebarOpen = false">
            <i class="fas fa-user-shield w-5"></i>
            <span>Kelola Akun</span>
        </a>
        
        <div class="pt-4 mt-4 border-t border-gray-800">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition" @click="mobileSidebarOpen = false">
                <i class="fas fa-globe w-5"></i>
                <span>Lihat Website</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition" @click="mobileSidebarOpen = false">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>
</aside>

<!-- Desktop Sidebar (Always visible on md+) -->
<aside class="bg-gray-900 text-white w-64 flex-shrink-0 hidden md:block overflow-y-auto h-screen sticky top-0">
    <div class="p-4 border-b border-gray-800 sticky top-0 bg-gray-900">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-teal-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-landmark text-white text-xl"></i>
            </div>
            <div>
                <h1 class="font-bold text-lg">Admin Desa</h1>
                <p class="text-xs text-gray-400">Pekuncen</p>
            </div>
        </div>
    </div>
    
    <nav class="p-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="{{ route('admin.berita.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.berita.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-newspaper w-5"></i>
            <span>Berita</span>
        </a>
        
        <a href="{{ route('admin.galeri.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.galeri.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-images w-5"></i>
            <span>Galeri Program</span>
        </a>
        <a href="{{ route('admin.umkm.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.umkm.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-list w-5"></i>
            <span>UMKM</span>
        </a>
        
        <div x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-envelope w-5"></i>
                    <span>Surat Menyurat</span>
                </div>
                <i class="fas fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
            </button>
            <div x-show="open" class="ml-6 mt-1 space-y-1" x-collapse>
                <a href="{{ route('admin.jenis-surat.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.jenis-surat.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition text-sm">
                    <i class="fas fa-tags w-4"></i>
                    <span>Jenis Surat</span>
                </a>
                <a href="{{ route('admin.syarat-surat.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.syarat-surat.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition text-sm">
                    <i class="fas fa-list-check w-4"></i>
                    <span>Syarat Surat</span>
                </a>
                <a href="{{ route('admin.pengajuan-surat.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.pengajuan-surat.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition text-sm">
                    <i class="fas fa-file-alt w-4"></i>
                    <span>Pengajuan Surat</span>
                </a>
            </div>
        </div>
        
        <a href="{{ route('admin.pengaduan.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pengaduan.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-comments w-5"></i>
            <span>Pengaduan</span>
        </a>
        
        <a href="{{ route('admin.anggaran.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.anggaran.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-chart-line w-5"></i>
            <span>Anggaran</span>
        </a>
        
        <a href="{{ route('admin.visi-misi.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.visi-misi.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-bullseye w-5"></i>
            <span>Visi Misi</span>
        </a>
        
        <a href="{{ route('admin.perangkat-desa.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.perangkat-desa.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-users w-5"></i>
            <span>Perangkat Desa</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-teal-600' : 'hover:bg-gray-800' }} transition">
            <i class="fas fa-user-shield w-5"></i>
            <span>Kelola Akun</span>
        </a>
        
        <div class="pt-4 mt-4 border-t border-gray-800">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                <i class="fas fa-globe w-5"></i>
                <span>Lihat Website</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>
</aside>

<style>
    /* Mobile sidebar styling */
    @media (max-width: 768px) {
        .mobile-sidebar {
            transform: translateX(-100%);
        }
        .mobile-sidebar.open {
            transform: translateX(0) !important;
        }
    }
    
    /* Rotate animation for chevron */
    .rotate-180 {
        transform: rotate(180deg);
    }
    
    /* Transition for collapsible menu */
    [x-cloak] {
        display: none;
    }
</style>