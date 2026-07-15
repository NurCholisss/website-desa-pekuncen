<footer class="bg-gray-900 text-gray-300">
    <div class="container-custom py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Tentang -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-teal-600 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-landmark text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Desa Pekuncen</h3>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    Desa Pekuncen merupakan desa yang terletak di Kecamatan Kroya, Kabupaten Cilacap, Jawa Tengah.
                </p>
                <div class="flex space-x-3">
                    <a href="https://www.facebook.com/groups/kampung.putan" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-teal-600 transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/pemdes_pekuncen_kroya/" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-teal-600 transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://www.youtube.com/@DESAPEKUNCENKROYA" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-teal-600 transition-colors">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Menu Cepat -->
            <div>
                <h4 class="font-semibold text-white text-lg mb-4">Menu Cepat</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Beranda</a></li>
                    <li><a href="{{ route('profil-desa') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Profil Desa</a></li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Berita</a></li>
                    <li><a href="{{ route('galeri.index') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Galeri</a></li>
                    <li><a href="{{ route('umkm.index') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>UMKM</a></li>
                    <li><a href="{{ route('anggaran.index') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>APBDes</a></li>
                    <li><a href="{{ route('layanan') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Layanan</a></li>
                </ul>
            </div>
            
            <!-- Layanan -->
            <div>
                <h4 class="font-semibold text-white text-lg mb-4">Layanan</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('layanan') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Pengajuan Surat Online</a></li>
                    <li><a href="{{ route('layanan') }}" class="hover:text-teal-400 transition flex items-center"><i class="fas fa-chevron-right text-teal-500 text-xs mr-2"></i>Pengaduan Masyarakat</a></li>
                </ul>
            </div>
            
            <!-- Kontak -->
            <div>
                <h4 class="font-semibold text-white text-lg mb-4">Kontak Kami</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-map-marker-alt text-teal-500 mt-1"></i>
                        <span class="text-gray-400">Jl. Mataram No. 365, Kroya, Cilacap, Jawa Tengah 53282</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-teal-500"></i>
                        <span class="text-gray-400">pemerintahdesapekuncen@gmail.com</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-clock text-teal-500"></i>
                        <span class="text-gray-400">Senin - Jumat: 07:00 - 15:00</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} Desa Pekuncen. All rights reserved.</p>
            <p class="text-gray-600 text-xs mt-1">Dibangun dengan <i class="fas fa-heart text-red-500"></i> untuk masyarakat Desa Pekuncen</p>
        </div>
    </div>
</footer>