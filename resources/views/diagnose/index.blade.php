@extends('app')

@section('title', 'Diagnosa Penyakit - DR.Chili')

@section('content')

<section class="bg-cream min-h-screen py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-900 mb-3">
                Diagnosa Penyakit Tanaman Cabai
            </h1>
            <p class="text-gray-600 text-lg">
                Pilih gejala yang terlihat pada tanaman cabai Anda
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8 rounded">
                <div class="flex">
                    <div class="shrink-0">
                        <svg class="h-5 w-5 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-semibold text-blue-800 mb-1">Cara Menggunakan:</h3>
                        <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                            <li>Amati tanaman cabai Anda dengan teliti</li>
                            <li>Centang semua gejala yang terlihat (bisa lebih dari 1)</li>
                            <li>Klik tombol "Diagnosa Sekarang" untuk mendapatkan hasil</li>
                        </ul>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="shrink-0">
                            <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ $errors->first() }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('diagnosa.process') }}" id="diagnosa-form">
                @csrf
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">
                            Daftar Gejala
                        </h3>
                        <div class="text-sm text-gray-600">
                            <span id="selected-count" class="font-semibold text-primary">0</span> gejala dipilih
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($gejalas as $gejala)
                            <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg hover:border-primary hover:bg-cream transition cursor-pointer group">
                                <input 
                                    type="checkbox" 
                                    name="gejala_ids[]" 
                                    value="{{ $gejala->id }}"
                                    class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary mt-0.5 shrink-0"
                                    onchange="updateSelectedCount()"
                                >
                                <div class="ml-3">
                                    <span class="block text-sm font-semibold text-gray-900 group-hover:text-primary transition">
                                        {{ $gejala->kode }}
                                    </span>
                                    <span class="block text-sm text-gray-600 mt-1">
                                        {{ $gejala->nama }}
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <button 
                        type="button"
                        onclick="resetForm()"
                        class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold"
                    >
                        Reset
                    </button>
                    
                    <button 
                        type="submit"
                        class="px-8 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition font-semibold shadow-lg hover:shadow-xl flex items-center space-x-2"
                    >
                        <span>Diagnosa Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">
                💡 Tips untuk Hasil Diagnosa yang Akurat
            </h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-primary mr-2 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>Periksa seluruh bagian tanaman: daun, batang, buah, dan akar</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-primary mr-2 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>Pilih hanya gejala yang benar-benar terlihat pada tanaman Anda</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-primary mr-2 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>Semakin banyak gejala yang tepat dipilih, hasil diagnosa akan semakin akurat</span>
                </li>
            </ul>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Update selected count
    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('input[name="gejala_ids[]"]:checked');
        const countElement = document.getElementById('selected-count');
        countElement.textContent = checkboxes.length;
        
        // Add animation
        countElement.classList.add('scale-125');
        setTimeout(() => {
            countElement.classList.remove('scale-125');
        }, 200);
    }

    // Reset form
    function resetForm() {
        const checkboxes = document.querySelectorAll('input[name="gejala_ids[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        updateSelectedCount();
    }

    // Initialize count on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateSelectedCount();
    });
</script>

<style>
    #selected-count {
        transition: transform 0.2s;
    }
    
    input[type="checkbox"]:checked + div span:first-child {
        color: #4CAF50;
    }
</style>
@endpush

@endsection
