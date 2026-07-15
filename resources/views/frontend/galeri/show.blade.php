@extends('layouts.app')

@section('title', $galeri->judul . ' - Galeri Desa Pekuncen')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('galeri.index') }}" class="hover:text-teal-600 transition">Galeri Program</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">{{ $galeri->judul }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Title & Meta -->
                    <div class="mb-8">
                        <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $galeri->judul }}</h1>
                        <div class="flex flex-wrap gap-4 text-gray-600 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt text-teal-600 mr-2"></i>
                                <span>{{ \Carbon\Carbon::parse($galeri->published_at)->format('d F Y') }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-user text-teal-600 mr-2"></i>
                                <span>{{ $galeri->user->name ?? 'Admin' }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-teal-600 mr-2"></i>
                                <span>{{ $galeri->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="w-16 h-1 bg-gradient-to-r from-teal-500 to-blue-500 rounded-full"></div>
                    </div>

                    <!-- Description -->
                    <div class="bg-white rounded-xl shadow-sm p-8 mb-8">
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            {!! nl2br(htmlspecialchars($galeri->deskripsi)) !!}
                        </div>
                    </div>


                </div>

                <!-- Sidebar -->
                <div>
                    <!-- Info Box -->
                    @if($galeri->thumbnail)
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
                            <img src="{{ Storage::url($galeri->thumbnail) }}" 
                                 alt="{{ $galeri->judul }}"
                                 class="w-full h-48 object-cover">
                        </div>
                    @endif

                    <!-- Related Programs -->
                    @if($galeriTerbaru->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm p-6 sticky top-20">
                            <h3 class="text-xl font-bold text-gray-800 mb-4">
                                <i class="fas fa-bookmark text-teal-600 mr-2"></i>Program Lainnya
                            </h3>
                            
                            <div class="space-y-4">
                                @foreach($galeriTerbaru as $other)
                                    <div class="border-l-4 border-teal-500 pl-4 hover:bg-gray-50 p-2 rounded transition">
                                        <p class="text-xs text-gray-500 mb-1">
                                            {{ \Carbon\Carbon::parse($other->published_at)->format('d M Y') }}
                                        </p>
                                        <a href="{{ route('galeri.show', $other->slug) }}" 
                                           class="text-gray-800 font-semibold hover:text-teal-600 transition line-clamp-2">
                                            {{ $other->judul }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Share Box -->
                    <div class="bg-teal-50 border border-teal-200 rounded-xl p-6 mt-6">
                        <h3 class="font-semibold text-gray-800 mb-4">
                            <i class="fas fa-share-alt text-teal-600 mr-2"></i>Bagikan
                        </h3>
                        <div class="flex gap-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('galeri.show', $galeri->slug)) }}" 
                               target="_blank" 
                               class="inline-flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($galeri->judul . ' ' . route('galeri.show', $galeri->slug)) }}" 
                               target="_blank"
                               class="inline-flex items-center justify-center w-10 h-10 bg-green-600 text-white rounded-full hover:bg-green-700 transition">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <button onclick="copyToClipboard('{{ route('galeri.show', $galeri->slug) }}')" 
                                    class="inline-flex items-center justify-center w-10 h-10 bg-gray-600 text-white rounded-full hover:bg-gray-700 transition">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="fixed inset-0 bg-black bg-opacity-90 hidden z-50 flex items-center justify-center p-4" onclick="closeLightbox(event)">
        <div class="relative max-w-4xl w-full" onclick="event.stopPropagation()">
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
            <img id="lightboxImage" src="" alt="" class="w-full rounded-lg">
            <p id="lightboxCaption" class="text-white text-center mt-4 text-sm"></p>
            <div class="flex justify-center gap-4 mt-6">
                <button onclick="previousImage()" class="text-white text-2xl hover:text-gray-300">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="nextImage()" class="text-white text-2xl hover:text-gray-300">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentImageIndex = 0;
        const images = {!! json_encode($galeri->galeriMedia->pluck('path_file')->map(fn($p) => Storage::url($p))->toArray()) !!};
        const captions = {!! json_encode($galeri->galeriMedia->pluck('nama_file')->toArray()) !!};

        function openLightbox(src, caption) {
            currentImageIndex = images.indexOf(src);
            document.getElementById('lightbox').classList.remove('hidden');
            document.getElementById('lightboxImage').src = src;
            document.getElementById('lightboxCaption').textContent = caption;
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(event) {
            if (event && event.target.id !== 'lightbox') return;
            document.getElementById('lightbox').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function nextImage() {
            currentImageIndex = (currentImageIndex + 1) % images.length;
            updateLightbox();
        }

        function previousImage() {
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            updateLightbox();
        }

        function updateLightbox() {
            document.getElementById('lightboxImage').src = images[currentImageIndex];
            document.getElementById('lightboxCaption').textContent = captions[currentImageIndex];
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(event) {
            if (document.getElementById('lightbox').classList.contains('hidden')) return;
            if (event.key === 'ArrowRight') nextImage();
            if (event.key === 'ArrowLeft') previousImage();
            if (event.key === 'Escape') closeLightbox();
        });

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Link berhasil disalin ke clipboard!');
            }).catch(() => {
                alert('Gagal menyalin link');
            });
        }
    </script>
    @endpush
@endsection
