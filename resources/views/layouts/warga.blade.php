<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Warga') - Desa Pekuncen</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .status-badge {
            @apply px-3 py-1 text-xs rounded-full font-medium;
        }
        .status-pending { @apply bg-yellow-100 text-yellow-800; }
        .status-diproses { @apply bg-blue-100 text-blue-800; }
        .status-selesai { @apply bg-green-100 text-green-800; }
        .status-ditolak { @apply bg-red-100 text-red-800; }
        .status-dikirim { @apply bg-purple-100 text-purple-800; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    @include('partials.warga.navbar')
    
    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8 max-w-6xl">
        @yield('content')
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>