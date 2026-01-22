@extends('app')

@section('title', 'Riwayat Diagnosa - DR.Chili')

@section('content')

<section class="bg-cream min-h-screen py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-3">
                Riwayat Diagnosa
            </h1>
            <p class="text-gray-600 text-lg">
                Semua riwayat diagnosa penyakit tanaman cabai Anda
            </p>
        </div>

        @if($diagnosas->count() > 0)
            <!-- Stats Card -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="shrink-0 bg-primary bg-opacity-10 rounded-lg p-3">
                            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Diagnosa</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $diagnosas->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Penyakit Terdeteksi</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $diagnosas->where('penyakit_id', '!=', null)->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="shrink-0 bg-orange-100 rounded-lg p-3">
                            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Tidak Terdeteksi</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $diagnosas->where('penyakit_id', null)->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History List -->
            <div class="space-y-4">
                @foreach($diagnosas as $diagnosa)
                    <a 
                        href="{{ route('diagnosa.result', $diagnosa->id) }}"
                        class="block bg-white rounded-lg shadow-md hover:shadow-xl transition p-6 group"
                    >
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <!-- Left Content -->
                            <div class="flex-1">
                                <div class="flex items-start space-x-4">
                                    <!-- Icon -->
                                    <div class="shrink-0">
                                        @if($diagnosa->penyakit)
                                            <div class="w-12 h-12 bg-primary bg-opacity-10 rounded-lg flex items-center justify-center">
                                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                        @else
                                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Info -->
                                    <div class="flex-1 min-w-0">
                                        @if($diagnosa->penyakit)
                                            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-primary transition">
                                                {{ $diagnosa->penyakit->nama }}
                                            </h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                Kode: {{ $diagnosa->penyakit->kode }} • Confidence: 
                                                <span
                                                    @class([
                                                        'font-semibold',
                                                        'text-primary' => $diagnosa->confidence >= 80,
                                                        'text-yellow-500' => $diagnosa->confidence >= 60 && $diagnosa->confidence < 80,
                                                        'text-red-500' => $diagnosa->confidence < 60,
                                                    ])
                                                >
                                                    {{ number_format($diagnosa->confidence, 1) }}%
                                                </span>
                                            </p>
                                        @else
                                            <h3 class="text-lg font-semibold text-gray-600 group-hover:text-gray-900 transition">
                                                Penyakit Tidak Terdeteksi
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1">
                                                Kombinasi gejala tidak sesuai dengan rule
                                            </p>
                                        @endif

                                        <!-- Date & Symptoms Count -->
                                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ $diagnosa->created_at->format('d M Y, H:i') }} WIB
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                </svg>
                                                {{ count($diagnosa->gejala_ids) }} gejala dipilih
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Arrow -->
                            <div class="mt-4 md:mt-0 md:ml-6 shrink-0">
                                <svg class="w-6 h-6 text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($diagnosas->hasPages())
                <div class="mt-8">
                    {{ $diagnosas->links() }}
                </div>
            @endif

        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-3">
                    Belum Ada Riwayat Diagnosa
                </h2>

                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                    Anda belum pernah melakukan diagnosa. Mulai diagnosa sekarang untuk melihat riwayat di sini.
                </p>

                <a 
                    href="{{ route('diagnosa') }}"
                    class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-semibold shadow-lg"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Mulai Diagnosa Pertama
                </a>
            </div>
        @endif

    </div>
</section>

@endsection
