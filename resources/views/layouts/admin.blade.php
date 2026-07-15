<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Desa Pekuncen</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        
        /* Sidebar Transitions */
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        
        /* Overlay untuk mobile saat sidebar terbuka */
        .sidebar-overlay {
            transition: opacity 0.3s ease-in-out;
        }
        
        /* Prevent body scroll saat sidebar terbuka di mobile */
        body.sidebar-open {
            overflow: hidden;
        }
        
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Admin form field styling */
        body.admin-theme input[type="text"],
        body.admin-theme input[type="email"],
        body.admin-theme input[type="tel"],
        body.admin-theme input[type="url"],
        body.admin-theme input[type="number"],
        body.admin-theme input[type="datetime-local"],
        body.admin-theme input[type="date"],
        body.admin-theme input[type="password"],
        body.admin-theme textarea,
        body.admin-theme select {
            border-color: #14b8a6 !important;
        }

        body.admin-theme input:focus,
        body.admin-theme textarea:focus,
        body.admin-theme select:focus {
            border-color: #0f766e !important;
            box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.2) !important;
        }

        .password-toggle-btn {
            z-index: 10;
        }

        .password-toggle-btn:focus {
            outline: none;
        }
        
        /* Mobile sidebar animation */
        @media (max-width: 767px) {
            .mobile-sidebar {
                transition: transform 0.3s ease-in-out;
                transform: translateX(-100%);
            }
            
            .mobile-sidebar.block {
                transform: translateX(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 admin-theme" x-data="{ mobileSidebarOpen: false }" :class="{'sidebar-open': mobileSidebarOpen}">
    
    <!-- Mobile Sidebar Overlay -->
    <div x-show="mobileSidebarOpen" 
         x-transition.opacity.duration.300
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-black/50 z-40 md:hidden sidebar-overlay"
         style="display: none;">
    </div>
    
    <div class="flex h-screen">
        <!-- Sidebar (Mobile & Desktop) -->
        @include('partials.admin.sidebar')
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header with Mobile Toggle Button -->
            @include('partials.admin.header')
            
            <!-- Breadcrumb -->
            @include('partials.admin.breadcrumb')
            
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                if (input.dataset.passwordToggleBound === 'true') {
                    return;
                }

                input.dataset.passwordToggleBound = 'true';
                const parent = input.parentElement;
                const wrapper = parent && parent.classList.contains('relative') ? parent : null;
                const container = wrapper || document.createElement('div');

                if (!wrapper) {
                    container.className = 'relative';
                    input.parentNode.insertBefore(container, input);
                    container.appendChild(input);
                }

                if (container.querySelector('.password-toggle-btn')) {
                    return;
                }

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700';
                button.setAttribute('aria-label', 'Lihat password');
                button.innerHTML = '<i class="fa-solid fa-eye"></i>';

                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    button.innerHTML = isHidden ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
                    button.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');
                });

                container.appendChild(button);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>