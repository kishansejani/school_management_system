<?php

namespace App\Filament\Resources\Standards;

use App\Enums\UserRole;
use App\Filament\Resources\Standards\Pages\CreateStandard;
use App\Filament\Resources\Standards\Pages\EditStandard;
use App\Filament\Resources\Standards\Pages\ListStandards;
use App\Filament\Resources\Standards\Schemas\StandardForm;
use App\Filament\Resources\Standards\Tables\StandardsTable;
use App\Models\Standard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StandardResource extends Resource
{
    protected static ?string $model = Standard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null && (
            $user->hasRole(UserRole::SuperAdmin)
            || $user->hasRole(UserRole::SchoolAdmin)
            || $user->hasRole(UserRole::Principal)
        );
    }

    public static function form(Schema $schema): Schema
    {
        return StandardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StandardsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStandards::route('/'),
            'create' => CreateStandard::route('/create'),
            'edit' => EditStandard::route('/{record}/edit'),
        ];
    }
}
