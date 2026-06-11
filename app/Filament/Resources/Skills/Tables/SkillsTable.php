<?php

namespace App\Filament\Resources\Skills\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SkillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.id')
                    ->label('User ID')
                    ->prefix('USR-')
                    ->sortable()
                    ->searchable()
                    ->fontFamily('mono')
                    ->color('gray'),

                TextColumn::make('skill_name')
                    ->label('Skill Name')
                    ->sortable()
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('proficiency_level')
                    ->label('Proficiency Level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Expert'       => 'success',
                        'Advanced'     => 'info',
                        'Intermediate' => 'warning',
                        'Beginner'     => 'danger',
                        default        => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Added')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('proficiency_level')
                    ->label('Proficiency Level')
                    ->options([
                        'Expert'       => 'Expert',
                        'Advanced'     => 'Advanced',
                        'Intermediate' => 'Intermediate',
                        'Beginner'     => 'Beginner',
                    ]),

                SelectFilter::make('category')
                    ->label('Category')
                    ->options([
                        'Frontend'   => 'Frontend',
                        'Backend'    => 'Backend',
                        'Database'   => 'Database',
                        'DevOps'     => 'DevOps',
                        'Design'     => 'Design',
                        'Mobile'     => 'Mobile',
                        'AI/ML'      => 'AI/ML',
                        'Soft Skill' => 'Soft Skill',
                    ]),

                SelectFilter::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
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