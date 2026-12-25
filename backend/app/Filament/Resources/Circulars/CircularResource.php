<?php

namespace App\Filament\Resources\Circulars;

use App\Filament\Resources\Circulars\Pages\CreateCircular;
use App\Filament\Resources\Circulars\Pages\EditCircular;
use App\Filament\Resources\Circulars\Pages\ListCirculars;
use App\Filament\Resources\Circulars\Schemas\CircularForm;
use App\Filament\Resources\Circulars\Tables\CircularsTable;
use App\Models\Circular;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CircularResource extends Resource
{
    protected static ?string $model = Circular::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|\UnitEnum|null $navigationGroup = 'Calendar & Notices';

    public static function form(Schema $schema): Schema
    {
        return CircularForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CircularsTable::configure($table);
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
            'index' => ListCirculars::route('/'),
            'create' => CreateCircular::route('/create'),
            'edit' => EditCircular::route('/{record}/edit'),
        ];
    }
}
