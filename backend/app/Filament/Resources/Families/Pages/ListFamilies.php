<?php

namespace App\Filament\Resources\Families\Pages;

use App\Enums\UserRole;
use App\Filament\Concerns\HasImportExport;
use App\Filament\Resources\Families\FamilyResource;
use App\Models\ParentProfile;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;

class ListFamilies extends ListRecords
{
    use HasImportExport;

    protected static string $resource = FamilyResource::class;

    protected function getExportColumns(): array
    {
        return ['name', 'email', 'phone', 'occupation', 'emergency_contact', 'address'];
    }

    protected function streamSpreadsheetExport(string $format): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $columns = $this->getExportColumns();
        $records = $this->getFilteredTableQuery()->with('user')->get();

        if ($format === 'xlsx') {
            return response()->streamDownload(function () use ($columns, $records) {
                $tmpPath = tempnam(sys_get_temp_dir(), 'families_') . '.xlsx';
                $writer = new \OpenSpout\Writer\XLSX\Writer;
                $writer->openToFile($tmpPath);
                $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues($columns));
                foreach ($records as $r) {
                    $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues([
                        (string) ($r->user?->name ?? ''),
                        (string) ($r->user?->email ?? ''),
                        (string) ($r->user?->phone ?? ''),
                        (string) ($r->occupation ?? ''),
                        (string) ($r->emergency_contact ?? ''),
                        (string) ($r->address ?? ''),
                    ]));
                }
                $writer->close();
                readfile($tmpPath);
                @unlink($tmpPath);
            }, 'families-export.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return response()->streamDownload(function () use ($columns, $records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns);
            foreach ($records as $r) {
                fputcsv($out, [
                    $r->user?->name ?? '',
                    $r->user?->email ?? '',
                    $r->user?->phone ?? '',
                    $r->occupation ?? '',
                    $r->emergency_contact ?? '',
                    $r->address ?? '',
                ]);
            }
            fclose($out);
        }, 'families-export.csv');
    }

    protected function handleSpreadsheetImport(string $storedPath): void
    {
        $fullPath = Storage::disk('local')->path($storedPath);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $schoolId = Auth::user()?->school_id;

        $reader = $ext === 'xlsx' ? new XlsxReader : new CsvReader;
        $reader->open($fullPath);

        $headers = null;
        $imported = 0;

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $cells = $row->toArray();
                if ($headers === null) {
                    $headers = array_map(fn ($h) => Str::snake(trim((string) $h)), $cells);
                    continue;
                }

                $data = [];
                foreach ($headers as $idx => $col) {
                    if ($col !== '') {
                        $data[$col] = isset($cells[$idx]) && $cells[$idx] !== '' ? (string) $cells[$idx] : null;
                    }
                }

                if (empty($data['email']) || empty($data['name'])) {
                    continue;
                }

                $user = User::firstOrCreate(
                    ['email' => $data['email']],
                    [
                        'school_id' => $schoolId,
                        'name' => $data['name'],
                        'phone' => $data['phone'] ?? null,
                        'role' => UserRole::Parent->value,
                        'password' => Hash::make($data['password'] ?? 'admin@123'),
                        'is_active' => true,
                    ]
                );

                ParentProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'school_id' => $schoolId,
                        'occupation' => $data['occupation'] ?? null,
                        'emergency_contact' => $data['emergency_contact'] ?? null,
                        'address' => $data['address'] ?? null,
                    ]
                );

                $imported++;
            }
            break;
        }

        $reader->close();
        Storage::disk('local')->delete($storedPath);

        Notification::make()
            ->title("Imported {$imported} family account(s)")
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getImportExportActions(allowImport: true),
            Action::make('create_family')
                ->label('New family account')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->modalWidth('4xl')
                ->form([
                    Section::make('Family & Guardian Details')
                        ->columns(2)
                        ->schema([
                            TextInput::make('name')->label('Parent / Guardian Name')->required()->maxLength(120),
                            TextInput::make('email')->email()->required()->unique(User::class, 'email'),
                            TextInput::make('phone')->tel()->maxLength(30),
                            TextInput::make('password')->password()->revealable()->required()->minLength(6),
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
                ->action(function (array $data): void {
                    $schoolId = Auth::user()?->school_id;
                    $user = User::create([
                        'school_id' => $schoolId,
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? null,
                        'role' => UserRole::Parent->value,
                        'password' => Hash::make($data['password']),
                        'is_active' => true,
                    ]);

                    ParentProfile::create([
                        'school_id' => $schoolId,
                        'user_id' => $user->id,
                        'occupation' => $data['occupation'] ?? null,
                        'emergency_contact' => $data['emergency_contact'] ?? null,
                        'address' => $data['address'] ?? null,
                    ]);

                    Notification::make()->title('Family account created')->success()->send();
                }),
        ];
    }
}
