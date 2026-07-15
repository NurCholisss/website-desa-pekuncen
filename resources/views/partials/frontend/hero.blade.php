<div class="relative bg-gradient-to-br from-teal-700 via-teal-600 to-blue-700 text-white overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    
    <div class="container-custom py-20 md:py-28 relative z-10">
        <div class="max-w-3xl mx-auto text-center animate-fade-in">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 leading-tight">
                {{ $title ?? 'Selamat Datang Di Website Desa Pekuncen' }}
            </h1>
            <p class="text-lg md:text-xl mb-8 text-teal-100 leading-relaxed">
                {{ $subtitle ?? 'Portal resmi desa untuk informasi dan layanan masyarakat.' }}
            </p>
            @if(isset($buttonText) && isset($buttonLink))
                <a href="{{ $buttonLink }}" class="inline-flex items-center px-8 py-3 bg-white text-teal-600 font-semibold rounded-full hover:bg-gray-100 transition-transform transform hover:scale-105 shadow-lg">
                    {{ $buttonText }}
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            @endif
        </div>
    </div>
    
    <!-- Wave Bottom -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" class="w-full">
            <path fill="#F9FAFB" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
        </svg>
    </div>
</div>