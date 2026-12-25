<?php

namespace App\Filament\Resources\StudentAttendances\Pages;

use App\Filament\Concerns\HasImportExport;
use App\Filament\Resources\StudentAttendances\StudentAttendanceResource;
use App\Models\AcademicYear;
use App\Models\Division;
use App\Models\School;
use App\Models\Standard;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListStudentAttendances extends ListRecords
{
    use HasImportExport;

    protected static string $resource = StudentAttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('monthly_template')
                ->label('Monthly Template')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->form([
                    TextInput::make('month')
                        ->label('Month (YYYY-MM)')
                        ->default(now()->format('Y-m'))
                        ->placeholder('2026-12')
                        ->required(),
                    Select::make('standard_id')
                        ->label('Standard / Grade')
                        ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                        ->required()
                        ->live(),
                    Select::make('division_id')
                        ->label('Division / Class')
                        ->options(fn (Get $get) => Division::query()
                            ->when($get('standard_id'), fn ($q, $sid) => $q->where('standard_id', $sid))
                            ->pluck('name', 'id')
                            ->toArray())
                        ->required(),
                ])
                ->action(fn (array $data): StreamedResponse => $this->downloadMonthlyTemplate(
                    $data['month'],
                    (int) $data['standard_id'],
                    (int) $data['division_id'],
                )),

            Action::make('monthly_import')
                ->label('Monthly Import')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('gray')
                ->form([
                    TextInput::make('month')
                        ->label('Effective Month (YYYY-MM)')
                        ->default(now()->format('Y-m'))
                        ->placeholder('2026-12')
                        ->required(),
                    Select::make('academic_year_id')
                        ->label('Academic Year')
                        ->options(fn () => AcademicYear::pluck('name', 'id')->toArray())
                        ->required(),
                    Select::make('standard_id')
                        ->label('Standard / Grade')
                        ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                        ->required()
                        ->live(),
                    Select::make('division_id')
                        ->label('Division / Class')
                        ->options(fn (Get $get) => Division::query()
                            ->when($get('standard_id'), fn ($q, $sid) => $q->where('standard_id', $sid))
                            ->pluck('name', 'id')
                            ->toArray())
                        ->required(),
                    FileUpload::make('file')
                        ->label('Select Filled Excel (.xlsx) or CSV File')
                        ->acceptedFileTypes([
                            'text/csv',
                            'text/plain',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ])
                        ->disk('local')
                        ->directory('imports')
                        ->required(),
                ])
                ->action(fn (array $data) => $this->processMonthlyImport($data)),

            ...$this->getImportExportActions(),
            CreateAction::make(),
        ];
    }

    protected function downloadMonthlyTemplate(string $month, int $standardId, int $divisionId): StreamedResponse
    {
        $date = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $daysInMonth = $date->daysInMonth;

        $students = Student::query()
            ->where('standard_id', $standardId)
            ->where('division_id', $divisionId)
            ->orderBy('roll_number')
            ->get();

        $headers = ['admission_number', 'student_name'];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $headers[] = (string) $d;
        }

        return response()->streamDownload(function () use ($headers, $students, $daysInMonth) {
            $tmpPath = tempnam(sys_get_temp_dir(), 'att_tpl_') . '.xlsx';
            $writer = new XlsxWriter;
            $writer->openToFile($tmpPath);
            $writer->addRow(Row::fromValues($headers));

            foreach ($students as $student) {
                $row = [$student->admission_number, $student->full_name];
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $row[] = 'P';
                }
                $writer->addRow(Row::fromValues($row));
            }

            $writer->close();
            readfile($tmpPath);
            @unlink($tmpPath);
        }, "attendance-template-{$month}.xlsx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    protected function processMonthlyImport(array $data): void
    {
        $monthStart = Carbon::createFromFormat('Y-m', $data['month'])->startOfMonth();
        $schoolId = Auth::user()?->school_id ?? School::query()->value('id');
        $markedBy = Auth::id();

        $fullPath = Storage::disk('local')->path($data['file']);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        $reader = $ext === 'xlsx' ? new XlsxReader : new CsvReader;
        $reader->open($fullPath);

        $headers = null;
        $markedCount = 0;

        $statusMap = [
            'p' => 'present',
            'present' => 'present',
            'a' => 'absent',
            'absent' => 'absent',
            'l' => 'late',
            'late' => 'late',
            'h' => 'half_day',
            'half_day' => 'half_day',
            'leave' => 'on_leave',
            'on_leave' => 'on_leave',
        ];

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $cells = $row->toArray();
                if ($headers === null) {
                    $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $cells);
                    continue;
                }

                $admIdx = array_search('admission_number', $headers, true);
                if ($admIdx === false || empty($cells[$admIdx])) {
                    continue;
                }

                $student = Student::query()
                    ->where('admission_number', trim((string) $cells[$admIdx]))
                    ->where('standard_id', (int) $data['standard_id'])
                    ->where('division_id', (int) $data['division_id'])
                    ->first();

                if (! $student) {
                    continue;
                }

                foreach ($headers as $colIdx => $colName) {
                    if (! ctype_digit($colName)) {
                        continue;
                    }
                    $dayNum = (int) $colName;
                    if ($dayNum < 1 || $dayNum > $monthStart->daysInMonth) {
                        continue;
                    }

                    $raw = strtolower(trim((string) ($cells[$colIdx] ?? '')));
                    if ($raw === '' || ! isset($statusMap[$raw])) {
                        continue;
                    }

                    $attDate = $monthStart->copy()->day($dayNum)->toDateString();
                    $status = $statusMap[$raw];

                    StudentAttendance::updateOrCreate(
                        [
                            'school_id' => $schoolId,
                            'student_id' => $student->id,
                            'date' => $attDate,
                        ],
                        [
                            'academic_year_id' => (int) $data['academic_year_id'],
                            'standard_id' => (int) $data['standard_id'],
                            'division_id' => (int) $data['division_id'],
                            'status' => $status,
                            'is_late' => $status === 'late',
                            'marked_by' => $markedBy,
                        ]
                    );
                    $markedCount++;
                }
            }
            break;
        }

        $reader->close();
        Storage::disk('local')->delete($data['file']);

        Notification::make()
            ->title("Marked {$markedCount} attendance record(s) for {$data['month']}")
            ->success()
            ->send();
    }
}
