<?php

namespace App\Filament\Resources\Families;

use App\Filament\Resources\Families\Pages\CreateFamily;
use App\Filament\Resources\Families\Pages\EditFamily;
use App\Filament\Resources\Families\Pages\ListFamilies;
use App\Filament\Resources\Families\Schemas\FamilyForm;
use App\Models\FeeInstallment;
use App\Models\ParentProfile;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FamilyResource extends Resource
{
    protected static ?string $model = ParentProfile::class;

    protected static ?string $navigationLabel = 'Families / Accounts';

    protected static ?string $modelLabel = 'Family Account';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Students & Staff';

    public static function form(Schema $schema): Schema
    {
        return FamilyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('family_name')
                    ->label('Family / Parent')
                    ->state(fn (ParentProfile $record): string => $record->family_name ?: ($record->user?->name ?? '—'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('user.phone')->label('Phone')->searchable()->toggleable(),
                TextColumn::make('user.email')->label('Email')->searchable()->toggleable(),
                TextColumn::make('students_count')->counts('students')->label('# Students')->sortable()->toggleable(),
                TextColumn::make('outstanding_balance')
                    ->label('Outstanding Balance')
                    ->state(function (ParentProfile $record): string {
                        $studentIds = $record->students->pluck('id');
                        $due = FeeInstallment::whereIn('student_id', $studentIds)->sum('amount');
                        $paid = FeeInstallment::whereIn('student_id', $studentIds)->sum('paid_amount');

                        return '₹' . number_format(max(0, (float) $due - (float) $paid), 2);
                    })
                    ->toggleable(),
                TextColumn::make('last_payment')
                    ->label('Last Payment')
                    ->state(function (ParentProfile $record): string {
                        $studentIds = $record->students->pluck('id');
                        $last = Payment::whereIn('student_id', $studentIds)->where('status', 'paid')->latest('paid_at')->first();

                        return $last ? '₹' . number_format((float) $last->total_amount, 2) : '—';
                    })
                    ->toggleable(),
                TextColumn::make('address')->limit(30)->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('quick_view')
                    ->label('Quick View')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->modalHeading(fn (ParentProfile $record) => $record->family_name ?: ($record->user?->name ?? 'Family Details'))
                    ->modalContent(fn (ParentProfile $record) => view('filament.modals.family-quick-view', ['family' => $record->load('user', 'students.standard', 'students.division')]))
                    ->modalSubmitAction(false),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFamilies::route('/'),
            'create' => CreateFamily::route('/create'),
            'edit' => EditFamily::route('/{record}/edit'),
        ];
    }
}
