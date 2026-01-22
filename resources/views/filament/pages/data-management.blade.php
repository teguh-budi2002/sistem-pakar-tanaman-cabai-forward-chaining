<x-filament-panels::page>
    <style>
        .danger-card {
            background-color: #fef2f2;
            border: 2px solid #fca5a5;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .danger-card-header {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .danger-icon {
            width: 2rem;
            height: 2rem;
            color: #dc2626;
            flex-shrink: 0;
        }
        
        .danger-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #7f1d1d;
            margin-bottom: 0.5rem;
        }
        
        .danger-text {
            font-size: 0.875rem;
            color: #991b1b;
            line-height: 1.5;
        }
        
        .danger-list {
            list-style: disc;
            margin-left: 2rem;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .danger-list li {
            margin-bottom: 0.25rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .stat-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .stat-icon svg {
            width: 2rem;
            height: 2rem;
        }
        
        .stat-icon.green {
            background-color: #d1fae5;
            color: #059669;
        }
        
        .stat-icon.red {
            background-color: #fee2e2;
            color: #dc2626;
        }
        
        .stat-icon.blue {
            background-color: #dbeafe;
            color: #2563eb;
        }
        
        .stat-icon.purple {
            background-color: #e9d5ff;
            color: #9333ea;
        }
        
        .stat-content h3 {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }
        
        .stat-content p {
            font-size: 1.875rem;
            font-weight: 700;
            color: #111827;
        }
        
        .info-card {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .info-header {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .info-icon {
            width: 1.5rem;
            height: 1.5rem;
            color: #2563eb;
            flex-shrink: 0;
        }
        
        .info-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }
        
        .info-text {
            font-size: 0.875rem;
            color: #1e40af;
            line-height: 1.5;
        }
        
        .instruction-card {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .instruction-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 1rem;
        }
        
        .instruction-list {
            list-style: decimal;
            margin-left: 1.5rem;
            font-size: 0.875rem;
            color: #374151;
            line-height: 1.8;
        }
        
        .instruction-list li {
            margin-bottom: 0.5rem;
        }
        
        .code-snippet {
            background-color: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-family: monospace;
            font-size: 0.875rem;
        }
    </style>

    <!-- Danger Warning Card -->
    <div class="danger-card">
        <div class="danger-card-header">
            <svg class="danger-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div style="flex: 1;">
                <h3 class="danger-title">⚠️ PERINGATAN PENTING!</h3>
                <div class="danger-text">
                    <p style="font-weight: 600; margin-bottom: 0.5rem;">Tombol "Resync Data" akan menghapus SEMUA data berikut:</p>
                    <ul class="danger-list">
                        <li><strong>Semua Gejala</strong> yang ada di database</li>
                        <li><strong>Semua Penyakit</strong> yang ada di database</li>
                        <li><strong>Semua Riwayat Diagnosa</strong> dari semua user</li>
                        <li><strong>Semua Relasi/Rules</strong> penyakit-gejala</li>
                    </ul>
                    <p style="font-weight: 700; margin-top: 0.75rem;">Tindakan ini TIDAK DAPAT DIBATALKAN!</p>
                    <p style="margin-top: 0.25rem;">Pastikan Anda telah backup data jika diperlukan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Total Gejala</h3>
                <p>{{ \App\Models\Gejala::count() }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Total Penyakit</h3>
                <p>{{ \App\Models\Penyakit::count() }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Total Rules</h3>
                <p>{{ \Illuminate\Support\Facades\DB::table('penyakit_gejalas')->count() }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Total Diagnosa</h3>
                <p>{{ \App\Models\Diagnosa::count() }}</p>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="info-card">
        <div class="info-header">
            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div style="flex: 1;">
                <h3 class="info-title">Tentang Resync Data</h3>
                <div class="info-text">
                    <p style="margin-bottom: 0.5rem;">Fitur ini digunakan untuk menyinkronkan ulang data gejala dan penyakit dari seeder.</p>
                    <p style="font-weight: 600; margin-top: 0.75rem; margin-bottom: 0.5rem;">Proses yang akan dilakukan:</p>
                    <ol style="list-style: decimal; margin-left: 2rem; margin-top: 0.5rem;">
                        <li>Menghapus semua data diagnosa (riwayat user)</li>
                        <li>Menghapus semua relasi penyakit-gejala</li>
                        <li>Menghapus semua data penyakit</li>
                        <li>Menghapus semua data gejala</li>
                        <li>Mengisi ulang dari GejalaSeeder</li>
                        <li>Mengisi ulang dari PenyakitSeeder</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions Card -->
    <div class="instruction-card">
        <h3 class="instruction-title">Cara Menggunakan</h3>
        <ol class="instruction-list">
            <li><strong>Backup data</strong> jika diperlukan (export database)</li>
            <li>Pastikan data di <span class="code-snippet">database/seeders/GejalaSeeder.php</span> sudah diperbarui</li>
            <li>Pastikan data di <span class="code-snippet">database/seeders/PenyakitSeeder.php</span> sudah diperbarui</li>
            <li>Klik tombol <strong style="color: #dc2626;">"Resync Data Gejala & Penyakit"</strong> di pojok kanan atas</li>
            <li>Baca peringatan dengan teliti</li>
            <li>Konfirmasi proses resync</li>
            <li>Tunggu hingga proses selesai</li>
            <li>Semua data akan di-reset dan diisi ulang dari seeder</li>
        </ol>
    </div>

</x-filament-panels::page>
