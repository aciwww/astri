<?php

namespace App\Filament\Resources\Contacts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('contact_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Email'     => 'info',
                        'Phone'     => 'success',
                        'LinkedIn'  => 'info',
                        'Instagram' => 'warning',
                        'GitHub'    => 'gray',
                        'Website'   => 'primary',
                        default     => 'gray',
                    })
                    ->sortable()
                    ->searchable(),

                TextColumn::make('contact_value')
                    ->label('Contact')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Copied!'),

                IconColumn::make('is_public')
                    ->label('Public')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Added')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('contact_type')
                    ->label('Type')
                    ->options([
                        'Email'     => 'Email',
                        'Phone'     => 'Phone',
                        'LinkedIn'  => 'LinkedIn',
                        'Instagram' => 'Instagram',
                        'GitHub'    => 'GitHub',
                        'Website'   => 'Website',
                    ]),

                TernaryFilter::make('is_public')
                    ->label('Public'),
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