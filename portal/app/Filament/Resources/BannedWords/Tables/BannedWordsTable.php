<?php

namespace App\Filament\Resources\BannedWords\Tables;

use App\Filament\Resources\BannedWords\Schemas\BannedWordForm;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BannedWordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('word')
            ->columns([
                TextColumn::make('word')->label('Palabra')->searchable()->sortable(),
                TextColumn::make('match')->label('Dónde se busca')
                    ->formatStateUsing(fn (string $state) => BannedWordForm::matches()[$state] ?? $state),
                TextColumn::make('exceptions')->label('Excepciones')->limit(40)->placeholder('—'),
                TextColumn::make('notes')->label('Notas')->searchable()->limit(40),
            ])
            ->filters([
                SelectFilter::make('match')->label('Dónde se busca')->options(BannedWordForm::matches()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
