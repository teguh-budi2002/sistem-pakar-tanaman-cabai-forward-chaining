<?php

namespace App\Filament\Pages;

use App\Models\Diagnosa;
use App\Models\Gejala;
use App\Models\Penyakit;
use Database\Seeders\GejalaSeeder;
use Database\Seeders\PenyakitSeeder;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Facades\DB;

class DataManagement extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static string $view = 'filament.pages.data-management';

    protected static ?string $navigationLabel = 'Data Management';

    protected static ?string $title = 'Data Management';

    protected static ?int $navigationSort = 5;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('resyncData')
                ->label('Resync Data Gejala & Penyakit')
                ->icon('heroicon-o-arrow-path')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('⚠️ PERINGATAN: Reset Semua Data!')
                ->modalDescription('Proses ini akan menghapus SEMUA data:
                
• Semua data Gejala
• Semua data Penyakit  
• Semua data Diagnosa (riwayat user)
• Semua relasi/pivot

Kemudian mengisi ulang Gejala & Penyakit dari seeder.

⚠️ TINDAKAN INI TIDAK DAPAT DIBATALKAN!

Apakah Anda yakin ingin melanjutkan?')
                ->modalSubmitActionLabel('Ya, Hapus Semua & Resync')
                ->modalCancelActionLabel('Batal')
                ->modalIcon('heroicon-o-exclamation-circle')
                ->modalIconColor('danger')
                ->action(function () {
                    try {
                        DB::beginTransaction();

                        DB::table('diagnosas')->delete();
                        DB::table('penyakit_gejalas')->delete();
                        DB::table('penyakits')->delete();
                        DB::table('gejalas')->delete();

                        $gejalaSeeder = new GejalaSeeder();
                        $gejalaSeeder->run();

                        $penyakitSeeder = new PenyakitSeeder();
                        $penyakitSeeder->run();

                        DB::commit();

                        Notification::make()
                            ->title('Resync Berhasil!')
                            ->body('Semua data telah dihapus dan berhasil di-resync dari seeder. 
                            
• Gejala: ' . Gejala::count() . ' data
• Penyakit: ' . Penyakit::count() . ' data
• Rules: ' . DB::table('penyakit_gejalas')->count() . ' relasi')
                            ->success()
                            ->duration(5000)
                            ->send();
                    } catch (\Exception $e) {
                        // Rollback on error
                        DB::rollBack();

                        // Error notification
                        Notification::make()
                            ->title('Resync Gagal!')
                            ->body('Terjadi kesalahan: ' . $e->getMessage())
                            ->danger()
                            ->duration(8000)
                            ->send();
                    }
                }),
        ];
    }
}
