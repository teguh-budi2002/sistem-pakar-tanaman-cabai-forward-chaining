<footer class="bg-gray-800 text-white {{ Request::is('/') ? 'mt-10' : '' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- About -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <h3 class="text-2xl font-bold">DR.Chili</h3>
                    <span class="text-3xl">🌶️</span>
                </div>
                <p class="text-gray-400 text-sm">
                    Sistem pakar untuk mendiagnosa penyakit pada tanaman cabai dengan metode forward chaining.
                </p>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Menu Cepat</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition text-sm">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#cara-kerja" class="text-gray-400 hover:text-white transition text-sm">
                            Cara Kerja
                        </a>
                    </li>
                    @auth
                    <li>
                        <a href="{{ route('diagnosa') }}" class="text-gray-400 hover:text-white transition text-sm">
                            Diagnosa
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('history') }}" class="text-gray-400 hover:text-white transition text-sm">
                            Riwayat Diagnosa
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>Telepon: (+62) 813-8973-8621</li>
                    <li>Alamat: Sidoarjo, Indonesia</li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-700 mt-8 pt-8 text-center">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} Septian Reynaldi Prasyattama. All rights reserved.
            </p>
        </div>
    </div>
</footer>
