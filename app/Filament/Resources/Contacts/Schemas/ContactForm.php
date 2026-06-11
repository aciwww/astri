<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactForm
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

                Select::make('contact_type')
                    ->label('Contact Type')
                    ->options([
                        'Email'     => 'Email',
                        'Phone'     => 'Phone',
                        'LinkedIn'  => 'LinkedIn',
                        'Instagram' => 'Instagram',
                        'GitHub'    => 'GitHub',
                        'Website'   => 'Website',
                    ])
                    ->required(),

                TextInput::make('contact_value')
                    ->label('Contact Value')
                    ->placeholder('cth: example@email.com / @username / https://...')
                    ->required()
                    ->maxLength(255),

                Toggle::make('is_public')
                    ->label('Tampilkan ke publik')
                    ->default(true)
                    ->columnSpanFull(),
            ]);
    }
}