<?php

namespace App\Filament\Resources\Profils\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfilForm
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

                TextInput::make('username')
                    ->label('Username')
                    ->placeholder('cth: astri.011')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('professional_vision')
                    ->label('Professional Vision')
                    ->placeholder('cth: Menjadi UI/UX Designer profesional')
                    ->maxLength(255),

                TextInput::make('location')
                    ->label('Location')
                    ->placeholder('cth: Jakarta, Indonesia')
                    ->maxLength(255),

                DatePicker::make('date_of_birth')
                    ->label('Date of Birth')
                    ->native(false)
                    ->displayFormat('d M Y'),

                Textarea::make('short_bio')
                    ->label('Short Bio')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                Textarea::make('mission')
                    ->label('Mission')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                FileUpload::make('photo_profiele')
                    ->label('Photo Profile')
                    ->image()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('1:1')
                    ->directory('profils/photos')
                    ->disk('public')
                    ->columnSpanFull(),
            ]);
    }
}