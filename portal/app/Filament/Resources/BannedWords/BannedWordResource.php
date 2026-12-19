<?php

namespace App\Filament\Resources\BannedWords;

use App\Filament\Resources\BannedWords\Pages\CreateBannedWord;
use App\Filament\Resources\BannedWords\Pages\EditBannedWord;
use App\Filament\Resources\BannedWords\Pages\ListBannedWords;
use App\Filament\Resources\BannedWords\Schemas\BannedWordForm;
use App\Filament\Resources\BannedWords\Tables\BannedWordsTable;
use App\Models\BannedWord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BannedWordResource extends Resource
{
    protected static ?string $model = BannedWord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static string|UnitEnum|null $navigationGroup = 'Nombres';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Palabras prohibidas';

    protected static ?string $modelLabel = 'palabra prohibida';

    protected static ?string $pluralModelLabel = 'palabras prohibidas';

    protected static ?string $recordTitleAttribute = 'word';

    public static function form(Schema $schema): Schema
    {
        return BannedWordForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BannedWordsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBannedWords::route('/'),
            'create' => CreateBannedWord::route('/create'),
            'edit' => EditBannedWord::route('/{record}/edit'),
        ];
    }
}
