<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PenyakitResource\Pages;
use App\Filament\Resources\PenyakitResource\RelationManagers;
use App\Models\Penyakit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PenyakitResource extends Resource
{
    protected static ?string $model = Penyakit::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationLabel = 'Penyakit';

    protected static ?string $pluralLabel = 'Penyakit';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Penyakit')
                    ->schema([
                        Forms\Components\TextInput::make('kode')
                            ->label('Kode Penyakit')
                            ->required()
                            ->maxLength(10)
                            ->unique(ignoreRecord: true)
                            ->placeholder('P01')
                            ->helperText('Format: P01, P02, dst.'),

                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Penyakit')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Antraknosa'),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->maxLength(1000)
                            ->placeholder('Deskripsi singkat tentang penyakit ini...'),

                        Forms\Components\Textarea::make('solusi')
                            ->label('Solusi & Penanganan')
                            ->required()
                            ->rows(4)
                            ->maxLength(1000)
                            ->placeholder('Cara menangani penyakit ini...'),
                    ]),

                Forms\Components\Section::make('Rule - Gejala Penyakit')
                    ->description('Pilih gejala-gejala yang menjadi ciri khas penyakit ini')
                    ->schema([
                        Forms\Components\CheckboxList::make('gejalas')
                            ->label('Gejala')
                            ->relationship('gejalas', 'nama')
                            ->options(function () {
                                return \App\Models\Gejala::orderBy('kode')->pluck('nama', 'id')->map(function ($nama, $id) {
                                    $gejala = \App\Models\Gejala::find($id);
                                    return $gejala->kode . ' - ' . $nama;
                                });
                            })
                            ->required()
                            ->searchable()
                            ->bulkToggleable()
                            ->columns(2)
                            ->gridDirection('row'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('danger'),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Penyakit')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('gejalas_count')
                    ->counts('gejalas')
                    ->label('Jumlah Gejala')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('diagnosas_count')
                    ->counts('diagnosas')
                    ->label('Total Diagnosa')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('kode', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\GejalasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPenyakits::route('/'),
            'create' => Pages\CreatePenyakit::route('/create'),
            'edit' => Pages\EditPenyakit::route('/{record}/edit'),
        ];
    }
}
