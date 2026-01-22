<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiagnosaResource\Pages;
use App\Models\Diagnosa;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class DiagnosaResource extends Resource
{
    protected static ?string $model = Diagnosa::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Riwayat Diagnosa';

    protected static ?string $pluralLabel = 'Riwayat Diagnosa';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('penyakit.nama')
                    ->label('Penyakit')
                    ->badge()
                    ->color(fn($record) => $record->penyakit ? 'success' : 'gray')
                    ->default('Tidak Terdeteksi'),

                Tables\Columns\TextColumn::make('confidence')
                    ->label('Confidence')
                    ->suffix('%')
                    ->sortable()
                    ->color(fn($state) => match (true) {
                        $state >= 80 => 'success',
                        $state >= 60 => 'warning',
                        $state >= 40 => 'danger',
                        default => 'gray',
                    })
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('jumlah_gejala')
                    ->label('Jumlah Gejala')
                    ->formatStateUsing(fn($state) => $state . ' gejala')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('penyakit_id')
                    ->label('Penyakit')
                    ->relationship('penyakit', 'nama')
                    ->preload(),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('created_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn($q) => $q->whereDate('created_at', '>=', $data['created_from']))
                            ->when($data['created_until'], fn($q) => $q->whereDate('created_at', '<=', $data['created_until']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Diagnosa')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('User'),
                        Infolists\Components\TextEntry::make('penyakit.nama')
                            ->label('Penyakit')
                            ->badge()
                            ->color('success')
                            ->default('Tidak Terdeteksi'),
                        Infolists\Components\TextEntry::make('confidence')
                            ->label('Confidence')
                            ->suffix('%'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal Diagnosa')
                            ->dateTime('d F Y, H:i'),
                    ])->columns(2),

                Infolists\Components\Section::make('Gejala yang Dipilih')
                    ->schema([
                        Infolists\Components\TextEntry::make('gejala_ids')
                            ->label('')
                            ->listWithLineBreaks()
                            ->formatStateUsing(function ($state, $record) {
                                static $index = 0;
                                $gejalaIds = $record->gejala_ids ?? [];

                                if (isset($gejalaIds[$index])) {
                                    $gejala = \App\Models\Gejala::find($gejalaIds[$index]);
                                    $index++;
                                    return $gejala ? $gejala->kode . ' - ' . $gejala->nama : '-';
                                }
                                return '-';
                            }),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDiagnosas::route('/'),
            'view' => Pages\ViewDiagnosa::route('/{record}'),
        ];
    }
}
