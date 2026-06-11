<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SkillForm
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

                TextInput::make('skill_name')
                    ->label('Skill Name')
                    ->required()
                    ->maxLength(255),

                Select::make('proficiency_level')
                    ->label('Proficiency Level')
                    ->options([
                        'Expert'       => 'Expert',
                        'Advanced'     => 'Advanced',
                        'Intermediate' => 'Intermediate',
                        'Beginner'     => 'Beginner',
                    ])
                    ->required(),

                Select::make('category')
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
                    ])
                    ->required(),
            ]);
    }
}