<?php

namespace App\Filament\Resources\Authors\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;


class AuthorsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->required(),

                Textarea::make('bio')
                    ->nullable()
                    ->rows(4),

                TextInput::make('github_handle')
                    ->unique(ignoreRecord: true)
                    ->nullable(),

                TextInput::make('twitter_handle')
                    ->unique(ignoreRecord: true)
                    ->nullable(),
                
            ]);
    }
}


