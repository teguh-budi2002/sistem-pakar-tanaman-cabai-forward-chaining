<?php

namespace App\Filament\Resources\PenyakitResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class GejalasRelationManager extends RelationManager
{
    protected static string $relationship = 'gejalas';

    protected static ?string $title = 'Gejala Penyakit';

    protected static ?string $label = 'Gejala';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id')
                    ->label('Gejala')
                    ->options(\App\Models\Gejala::orderBy('kode')->pluck('nama', 'id')->map(function ($nama, $id) {
                        $gejala = \App\Models\Gejala::find($id);
                        return $gejala->kode . ' - ' . $nama;
                    }))
                    ->required()
                    ->searchable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama')
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Gejala')
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect(),
            ])
            ->actions([
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DetachBulkAction::make(),
                ]),
            ]);
    }
}
