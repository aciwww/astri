<?php

namespace App\Filament\Resources\Profils\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfilsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_profiele')
                    ->label('Photo')
                    ->circular(),

                TextColumn::make('user.name')
                    ->label('User')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('username')
                    ->label('Username')
                    ->sortable()
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('professional_vision')
                    ->label('Professional Vision')
                    ->limit(40)
                    ->color('gray')
                    ->toggleable(),

                TextColumn::make('short_bio')
                    ->label('Short Bio')
                    ->limit(40)
                    ->color('gray')
                    ->toggleable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->limit(40)
                    ->color('gray')
                    ->toggleable(),

                TextColumn::make('location')
                    ->label('Location')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('date_of_birth')
                    ->label('Date of Birth')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Added')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

               TextColumn::make('description')
                 ->label('Description')
                ->limit(40)
                ->color('gray')
                ->toggleable(),

TextColumn::make('location') // lanjut ke sini
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50]);
    }
}