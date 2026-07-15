@extends('layouts.app')

@section('title', $galeri->judul . ' - Galeri Desa Pekuncen')

@section('content')
    @php
        $mediaItems = collect($galeri->galeriMedia ?? []);
        if ($mediaItems->isEmpty() && $galeri->thumbnail) {
            $mediaItems = collect([(object) ['path_file' => $galeri->thumbnail, 'nama_file' => $galeri->judul]]);
        }
        $heroMedia = $mediaItems->first();
    @endphp

    <div class="bg-gray-100 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <nav class="text-sm text-gray-600 mb-6">
                <a href="{{ route('home') }}" class="hover:text-teal-600">Beranda</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('galeri.index') }}" class="hover:text-teal-600">Galeri</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">{{ Str::limit($galeri->judul, 50) }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        @if($heroMedia)
                            <img src="{{ Storage::url($heroMedia->path_file) }}" alt="{{ $galeri->judul }}" class="w-full h-96 object-cover">
                        @endif
                        <div class="p-8">
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $galeri->judul }}</h1>

                            <div class="flex flex-wrap gap-4 items-center text-sm text-gray-500 mb-6 pb-4 border-b">
                                <span class="flex items-center gap-2"><i class="far fa-calendar-alt"></i>{{ \Carbon\Carbon::parse($galeri->published_at)->format('d F Y') }}</span>
                                <span class="flex items-center gap-2"><i class="far fa-user"></i>{{ $galeri->user->name ?? 'Admin' }}</span>
                                <span class="flex items-center gap-2"><i class="far fa-clock"></i>{{ $galeri->created_at->format('d M Y') }}</span>
                            </div>

                            <div class="prose max-w-none text-gray-700 leading-relaxed">
                                {!! nl2br(htmlspecialchars($galeri->deskripsi)) !!}
                            </div>
                        </div>
                    </div>

                    @if($mediaItems->count() > 1)
                        <div class="mt-8 grid grid-cols-2 gap-4">
                            @foreach($mediaItems as $media)
                                <button type="button" onclick="openLightbox('{{ Storage::url($media->path_file) }}', '{{ $media->nama_file }}')" class="overflow-hidden rounded-3xl border border-gray-200 bg-white hover:shadow-lg transition">
                                    <img src="{{ Storage::url($media->path_file) }}" alt="{{ $media->nama_file }}" class="w-full h-48 object-cover">
                                    <div class="p-4">
                                        <p class="text-sm font-semibold text-gray-800">{{ $media->nama_file }}</p>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                        <h3 class="text-xl font-semibold mb-4 border-b pb-3">Galeri Terbaru</h3>
                        <div class="space-y-4">
                            @forelse($galeriTerbaru as $item)
                                <a href="{{ route('galeri.show', $item->slug) }}" class="block group">
                                    <div class="flex items-start gap-3">
                                        @if($item->thumbnail)
                                            <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->judul }}" class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-gradient-to-r from-teal-400 to-blue-500 rounded-lg flex items-center justify-center text-white">
                                                <i class="fas fa-images"></i>
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600 transition line-clamp-2">{{ $item->judul }}</h4>
                                            <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="text-gray-500">Belum ada galeri terbaru</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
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
        const images = {!! json_encode($mediaItems->pluck('path_file')->map(fn($p) => Storage::url($p))->toArray()) !!};
        const captions = {!! json_encode($mediaItems->pluck('nama_file')->toArray()) !!};

        function openLightbox(src, caption) {
            if (!images.length) return;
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
            if (!images.length) return;
            currentImageIndex = (currentImageIndex + 1) % images.length;
            updateLightbox();
        }

        function previousImage() {
            if (!images.length) return;
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            updateLightbox();
        }

        function updateLightbox() {
            if (!images.length) return;
            document.getElementById('lightboxImage').src = images[currentImageIndex];
            document.getElementById('lightboxCaption').textContent = captions[currentImageIndex];
        }

        document.addEventListener('keydown', function(event) {
            if (document.getElementById('lightbox').classList.contains('hidden')) return;
            if (event.key === 'ArrowRight') nextImage();
            if (event.key === 'ArrowLeft') previousImage();
            if (event.key === 'Escape') closeLightbox();
        });

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => { alert('Link berhasil disalin ke clipboard!'); }).catch(() => { alert('Gagal menyalin link'); });
        }
    </script>
    @endpush
@endsection
