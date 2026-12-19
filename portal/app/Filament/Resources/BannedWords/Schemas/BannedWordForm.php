<?php

namespace App\Filament\Resources\BannedWords\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BannedWordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('word')
                    ->label('Palabra')
                    ->helperText('En minúsculas, solo letras y cifras, sin símbolos ni espacios.')
                    ->required()
                    ->minLength(2)
                    ->maxLength(64)
                    ->regex('/^[a-z0-9]+$/')
                    ->unique(ignoreRecord: true),
                Select::make('match')
                    ->label('Dónde se busca')
                    ->options(self::matches())
                    ->default('contains')
                    ->required(),
                TextInput::make('exceptions')
                    ->label('Excepciones')
                    ->helperText('Nombres reales que la contienen, separados por comas. Por ejemplo, ignazi para «nazi». Solo para «En cualquier parte».')
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('notes')->label('Notas')->maxLength(255)->columnSpanFull(),
            ]);
    }

    public static function matches(): array
    {
        return [
            'contains' => 'En cualquier parte (también h1t.ler)',
            'word' => 'Solo como palabra suelta (waffen.ss, no vanessa)',
            'number' => 'Cifra exacta (juan88, no juan1988)',
        ];
    }
}
