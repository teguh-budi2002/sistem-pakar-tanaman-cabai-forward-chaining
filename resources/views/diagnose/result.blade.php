@extends('app')

@section('title', 'Hasil Diagnosa - DR.Chili')

@section('content')

<section class="bg-cream min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-3">
                Hasil Diagnosa
            </h1>
            <p class="text-gray-600">
                Tanggal: {{ $diagnosa->created_at->format('d F Y, H:i') }} WIB
            </p>
        </div>

        @if($diagnosa->penyakit)
            <!-- Result Found -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-6">
                <!-- Header Card -->
                <div class="bg-gradient-to-r from-primary to-green-600 p-8 text-white">
                    <div class="flex items-center space-x-4">
                        <div class="shrink-0">
                            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm opacity-90 mb-1">Penyakit Terdeteksi</p>
                            <h2 class="text-3xl font-bold">{{ $diagnosa->penyakit->nama }}</h2>
                            <p class="text-sm opacity-90 mt-1">Kode: {{ $diagnosa->penyakit->kode }}</p>
                        </div>
                    </div>
                </div>

                <!-- Confidence Score -->
                <div class="p-8 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tingkat Keyakinan</h3>
                    
                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-gray-700">{{ $confidenceLevel }}</span>
                            <span
                                @class([
                                    'text-2xl font-bold',
                                    'text-primary' => $diagnosa->confidence >= 80,
                                    'text-yellow-500' => $diagnosa->confidence >= 60 && $diagnosa->confidence < 80,
                                    'text-red-500' => $diagnosa->confidence < 60,
                                ])
                            >
                                {{ number_format($diagnosa->confidence, 1) }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                            <div 
                                class="h-4 rounded-full transition-all duration-1000 ease-out {{ $diagnosa->confidence >= 80 ? 'bg-primary' : ($diagnosa->confidence >= 60 ? 'bg-yellow-500' : 'bg-orange-500') }}"
                                style="width: {{ $diagnosa->confidence }}%"
                            ></div>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600">
                        <span class="font-semibold">{{ count($diagnosa->matched_gejalas) }}</span> dari 
                        <span class="font-semibold">{{ $diagnosa->penyakit->gejalas->count() }}</span> gejala yang sesuai dengan rule penyakit ini
                    </p>
                </div>

                <!-- Matched Symptoms -->
                <div class="p-8 border-b border-gray-200 bg-green-50">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Gejala yang Cocok dengan Rule
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($matchedGejalas as $gejala)
                            <div class="flex items-start p-3 bg-white rounded-lg border border-green-200">
                                <svg class="w-5 h-5 text-primary mr-2 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <span class="font-semibold text-sm text-gray-900">{{ $gejala->kode }}</span>
                                    <span class="text-sm text-gray-700"> - {{ $gejala->nama }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Selected Symptoms -->
                <div class="p-8 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Gejala yang Anda Pilih ({{ $selectedGejalas->count() }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($selectedGejalas as $gejala)
                            <div class="flex items-start p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <span class="text-gray-600 mr-2">•</span>
                                <div>
                                    <span class="font-semibold text-sm text-gray-900">{{ $gejala->kode }}</span>
                                    <span class="text-sm text-gray-700"> - {{ $gejala->nama }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Solution -->
                @if($diagnosa->penyakit->solusi)
                    <div class="p-8 bg-blue-50">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            Solusi & Penanganan
                        </h3>
                        <div class="bg-white p-4 rounded-lg border border-blue-200">
                            <p class="text-gray-700 leading-relaxed">{{ $diagnosa->penyakit->solusi }}</p>
                        </div>
                    </div>
                @endif
            </div>

        @else
            <!-- No Result Found -->
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-900 mb-3">
                    Penyakit Tidak Terdeteksi
                </h2>
                
                <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
                    Berdasarkan gejala yang Anda pilih, sistem tidak dapat mencocokkan dengan penyakit yang ada di database. 
                    Kemungkinan kombinasi gejala tidak sesuai dengan rule yang tersedia.
                </p>

                <!-- Selected Symptoms -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Gejala yang Anda Pilih:</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-left">
                        @foreach($selectedGejalas as $gejala)
                            <div class="flex items-start p-3 bg-white rounded-lg border border-gray-200">
                                <span class="text-gray-600 mr-2">•</span>
                                <div>
                                    <span class="font-semibold text-sm text-gray-900">{{ $gejala->kode }}</span>
                                    <span class="text-sm text-gray-700"> - {{ $gejala->nama }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded text-left">
                    <h4 class="font-semibold text-yellow-800 mb-2">Saran:</h4>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• Periksa kembali gejala pada tanaman Anda dengan lebih teliti</li>
                        <li>• Coba diagnosa ulang dengan memilih gejala yang lebih spesifik</li>
                        <li>• Konsultasikan dengan ahli pertanian jika masalah berlanjut</li>
                    </ul>
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8">
            <a 
                href="{{ route('diagnosa') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-semibold shadow-lg"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Diagnosa Lagi
            </a>
            
            <a 
                href="{{ route('history') }}" 
                class="inline-flex items-center justify-center px-6 py-3 border-2 border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition font-semibold"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Lihat Riwayat
            </a>
            
            <a 
                href="{{ route('home') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Kembali ke Home
            </a>
        </div>

    </div>
</section>

@push('scripts')
<script>
    // Animate progress bar on load
    document.addEventListener('DOMContentLoaded', function() {
        const progressBar = document.querySelector('[style*="width"]');
        if (progressBar) {
            progressBar.style.width = '0%';
            setTimeout(() => {
                progressBar.style.width = '{{ $diagnosa->confidence }}%';
            }, 100);
        }
    });
</script>
@endpush

@endsection
