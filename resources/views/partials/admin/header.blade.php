<header class="bg-white shadow-sm sticky top-0 z-30">
    <div class="px-4 md:px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <!-- Mobile Sidebar Toggle Button -->
            <button @click="mobileSidebarOpen = !mobileSidebarOpen" 
                    class="md:hidden text-gray-600 focus:outline-none hover:text-teal-600 transition p-2 rounded-lg hover:bg-gray-100">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <!-- Mobile Logo (hanya tampil di mobile) -->
            <div class="flex md:hidden items-center space-x-2">
                <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-landmark text-white text-sm"></i>
                </div>
                <span class="font-bold text-gray-800">Admin Panel</span>
            </div>
            
            <!-- Desktop Title -->
            <h2 class="hidden md:block text-xl font-semibold text-gray-800">@yield('header-title', 'Dashboard')</h2>
        </div>
        
        <div class="flex items-center space-x-3 md:space-x-4">            
            <!-- User Menu -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none p-1 rounded-lg hover:bg-gray-100 transition">
                    <div class="w-8 h-8 bg-gradient-to-r from-teal-600 to-blue-600 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <span class="hidden md:inline text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                    <i class="fas fa-chevron-down text-gray-500 text-xs hidden md:inline"></i>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50" x-cloak>
                    <div class="px-4 py-3 border-b bg-gray-50">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profil</a>
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Pengaturan</a>
                    <hr class="my-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>