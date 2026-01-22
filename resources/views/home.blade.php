@extends('app')

@section('title', 'DR.Chili - Cek Penyakit Tanaman Cabai Anda')

@section('content')

<section class="bg-cream min-h-[calc(100vh-4rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div>
                    <p class="text-gray-600 font-medium mb-2">Halo, Selamat Datang</p>
                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight">
                        Cek Penyakit<br>
                        Tanaman Cabai<br>
                        Anda di <span class="text-primary">DR.Chili!</span>
                    </h1>
                </div>
                
                <p class="text-gray-600 text-lg leading-relaxed">
                    Segera diagnosa penyakit pada tanaman cabai anda sebelum menyebar dan merusak hasil panen. Lindungi kebunmu, sayangi usahamu dengan melakukan diagnosa lebih awal melalui sistem cerdas di website ini.
                </p>
                
                @auth
                    <a href="{{ route('diagnosa') }}" class="inline-block px-8 py-4 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-semibold text-lg shadow-lg hover:shadow-xl">
                        Mulai Diagnosa!
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-semibold text-lg shadow-lg hover:shadow-xl">
                        Mulai Diagnosa!
                    </a>
                @endauth
            </div>
            
            <div class="relative">
                <div class="relative z-10">
                    <div class="text-center">
                        <img src="{{ asset('/images/hero-main-image.png') }}" alt="hero image" class="w-full h-auto max-w-md mx-auto">
                    </div>
                </div>
                
                <div class="absolute top-10 right-10 w-20 h-20 bg-primary opacity-10 rounded-full blur-xl"></div>
                <div class="absolute bottom-10 left-10 w-32 h-32 bg-chili-red opacity-10 rounded-full blur-xl"></div>
            </div>
        </div>
    </div>
</section>

<!-- Cara Kerja Section -->
<section id="cara-kerja" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                Cara Kerja Sistem
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Sistem pakar DR.Chili menggunakan metode <span class="font-semibold text-primary">Forward Chaining</span> untuk mendiagnosa penyakit tanaman cabai
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                    1
                </div>
                <h3 class="text-xl font-semibold mb-2">Login</h3>
                <p class="text-gray-600">
                    Daftar atau masuk ke akun Anda
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                    2
                </div>
                <h3 class="text-xl font-semibold mb-2">Pilih Gejala</h3>
                <p class="text-gray-600">
                    Centang gejala yang terlihat pada tanaman cabai
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                    3
                </div>
                <h3 class="text-xl font-semibold mb-2">Diagnosa</h3>
                <p class="text-gray-600">
                    Sistem akan menganalisa dengan forward chaining
                </p>
            </div>
            
            <!-- Step 4 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                    4
                </div>
                <h3 class="text-xl font-semibold mb-2">Hasil & Solusi</h3>
                <p class="text-gray-600">
                    Dapatkan hasil diagnosa dan solusi penanganan
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                Kenapa Memilih DR.Chili?
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">🎯</div>
                <h3 class="text-xl font-semibold mb-3">Akurat</h3>
                <p class="text-gray-600">
                    Menggunakan knowledge base dari para ahli pertanian dengan metode forward chaining
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="text-xl font-semibold mb-3">Cepat</h3>
                <p class="text-gray-600">
                    Hasil diagnosa didapatkan dalam hitungan detik tanpa perlu menunggu
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">📊</div>
                <h3 class="text-xl font-semibold mb-3">Riwayat Lengkap</h3>
                <p class="text-gray-600">
                    Simpan dan pantau riwayat diagnosa untuk tracking perkembangan tanaman
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-primary mt-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">
            Siap Melindungi Tanaman Cabai Anda?
        </h2>
        <p class="text-white text-lg mb-8 opacity-90">
            Jangan biarkan penyakit merusak hasil panen Anda. Mulai diagnosa sekarang!
        </p>
        @auth
            <a href="{{ route('diagnosa') }}" class="inline-block px-10 py-4 bg-white text-primary rounded-lg hover:bg-gray-100 transition font-semibold text-lg shadow-lg">
                Mulai Diagnosa Sekarang
            </a>
        @else
            <a href="{{ route('register') }}" class="inline-block px-10 py-4 bg-white text-primary rounded-lg hover:bg-gray-100 transition font-semibold text-lg shadow-lg">
                Daftar Gratis
            </a>
        @endauth
    </div>
</section>

@endsection
