<?php

namespace App\Filament\Resources\Families;

use App\Filament\Resources\Families\Pages\ListFamilies;
use App\Models\FeeInstallment;
use App\Models\ParentProfile;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Family / Parent')->searchable()->sortable()->toggleable(),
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
                    ->modalHeading(fn (ParentProfile $record) => $record->user?->name ?? 'Family Details')
                    ->modalContent(fn (ParentProfile $record) => view('filament.modals.family-quick-view', ['family' => $record->load('user', 'students.standard', 'students.division')]))
                    ->modalSubmitAction(false),
                Action::make('edit_family')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->iconButton()
                    ->modalWidth('4xl')
                    ->fillForm(fn (ParentProfile $record): array => [
                        'name' => $record->user?->name,
                        'phone' => $record->user?->phone,
                        'occupation' => $record->occupation,
                        'emergency_contact' => $record->emergency_contact,
                        'address' => $record->address,
                        'billing_same_as_mailing' => true,
                    ])
                    ->form([
                        Section::make('Family & Guardian Details')
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')->label('Parent / Guardian Name')->required()->maxLength(120),
                                TextInput::make('phone')->tel()->maxLength(30),
                                TextInput::make('occupation')->maxLength(100),
                                TextInput::make('emergency_contact')->label('Emergency Contact')->tel()->maxLength(30),
                            ]),
                        Section::make('Statement settings for this family')
                            ->columns(2)
                            ->schema([
                                Select::make('statement_send_to')
                                    ->label('Send statements to')
                                    ->options(['follow_school' => 'Follow the school', 'primary_parent' => 'Primary parent', 'both_parents' => 'Both parents'])
                                    ->default('follow_school'),
                                Select::make('statement_deliver_by')
                                    ->label('Deliver by')
                                    ->options(['follow_school' => 'Follow the school', 'email' => 'Email', 'print' => 'Print'])
                                    ->default('follow_school'),
                                Select::make('statement_language')
                                    ->label('Language')
                                    ->options(['follow_school' => 'Follow the school', 'english' => 'English'])
                                    ->default('follow_school'),
                                Select::make('statement_email_target')
                                    ->label("Which contact's email gets statements")
                                    ->options(['main_email' => "The family's main email", 'secondary_email' => 'Secondary contact email'])
                                    ->default('main_email'),
                                Textarea::make('statement_note')
                                    ->label('Statement note')
                                    ->placeholder('Prints on every statement for this family')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Billing Address')
                            ->schema([
                                Textarea::make('address')->label('Mailing Address')->rows(2),
                                Checkbox::make('billing_same_as_mailing')
                                    ->label('Billing address is the same as mailing address')
                                    ->default(true)
                                    ->live(),
                                Textarea::make('billing_address')
                                    ->label('Billing Address')
                                    ->rows(2)
                                    ->visible(fn (Get $get): bool => ! (bool) $get('billing_same_as_mailing')),
                            ]),
                    ])
                    ->action(function (ParentProfile $record, array $data): void {
                        $record->user?->update([
                            'name' => $data['name'],
                            'phone' => $data['phone'] ?? null,
                        ]);
                        $record->update([
                            'occupation' => $data['occupation'] ?? null,
                            'emergency_contact' => $data['emergency_contact'] ?? null,
                            'address' => $data['address'] ?? null,
                        ]);
                        Notification::make()->title('Family account updated')->success()->send();
                    }),
                DeleteAction::make()->iconButton(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFamilies::route('/'),
        ];
    }
}
