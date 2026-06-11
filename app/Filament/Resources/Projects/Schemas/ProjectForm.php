<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('project_title')
                    ->label('Project Title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('project_url')
                    ->label('Project URL')
                    ->url()
                    ->placeholder('https://example.com')
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->maxLength(1000)
                    ->columnSpanFull(),

                FileUpload::make('thumbnail')
                ->label('Photo Profile')
                ->image()
                ->disk('public')
                ->directory('profils/photos')
                ->required()
                ->columnSpanFull(),
            ]);
    }
}