<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <span class="text-2xl font-bold text-gray-800">DR.Chili</span>
                    <span class="text-3xl">🌶️</span>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary font-medium transition {{ request()->routeIs('home') ? 'text-primary' : '' }}">
                    Home
                </a>
                <a href="{{ route('home') }}#cara-kerja" class="text-gray-700 hover:text-primary font-medium transition">
                    Cara Kerja
                </a>
            </div>
            
            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center space-x-3">
                @auth
                    <a href="{{ route('diagnosa') }}" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-medium">
                        Diagnosa
                    </a>
                    <a href="{{ route('history') }}" class="px-6 py-2 text-gray-700 hover:text-primary transition font-medium">
                        Riwayat
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-6 py-2 text-gray-700 hover:text-chili-red transition font-medium">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-medium">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-2 border-2 border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition font-medium">
                        Register
                    </a>
                @endauth
            </div>
            
            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" type="button" class="text-gray-700 hover:text-primary focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-cream hover:text-primary rounded-md font-medium">
                Home
            </a>
            <a href="{{ route('home') }}#cara-kerja" class="block px-3 py-2 text-gray-700 hover:bg-cream hover:text-primary rounded-md font-medium">
                Cara Kerja
            </a>
            
            @auth
                <a href="{{ route('diagnosa') }}" class="block px-3 py-2 text-gray-700 hover:bg-cream hover:text-primary rounded-md font-medium">
                    Diagnosa
                </a>
                <a href="{{ route('history') }}" class="block px-3 py-2 text-gray-700 hover:bg-cream hover:text-primary rounded-md font-medium">
                    Riwayat
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-gray-700 hover:bg-cream hover:text-chili-red rounded-md font-medium">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 bg-primary text-white rounded-md hover:bg-primary-dark font-medium text-center">
                    Login
                </a>
                <a href="{{ route('register') }}" class="block px-3 py-2 border-2 border-primary text-primary rounded-md hover:bg-primary hover:text-white font-medium text-center">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

@push('scripts')
<script>
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    mobileMenuButton?.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
@endpush
