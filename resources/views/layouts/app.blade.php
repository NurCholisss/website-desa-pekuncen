<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Desa Pekuncen') - Sistem Informasi Desa Pekuncen</title>
    <meta name="description" content="@yield('description', 'Portal resmi Desa Pekuncen - Informasi dan layanan masyarakat')">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #0D9488 0%, #2563EB 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        .password-toggle-btn {
            z-index: 10;
        }

        .password-toggle-btn:focus {
            outline: none;
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('bodyClass', 'bg-gray-50')">
    <!-- Navbar -->
    @include('partials.frontend.navbar')
    
    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('partials.frontend.footer')
    
    <!-- Scripts -->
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