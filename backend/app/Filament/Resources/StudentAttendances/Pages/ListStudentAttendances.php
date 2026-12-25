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
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListStudentAttendances extends Page
{
    use HasImportExport;

    protected static string $resource = StudentAttendanceResource::class;

    protected static ?string $title = 'Student Attendances';

    protected string $view = 'filament.resources.student-attendances.pages.list-student-attendances';

    public string $attendanceDate = '';

    public ?int $selectedStandardId = null;

    public ?int $selectedDivisionId = null;

    public string $search = '';

    public bool $reasonModalOpen = false;

    public ?int $reasonStudentId = null;

    public string $reasonStudentName = '';

    public string $reasonStatus = 'late';

    public string $reasonText = '';

    public function mount(): void
    {
        $this->attendanceDate = now()->toDateString();
    }

    public function updatedSelectedStandardId(): void
    {
        $this->selectedDivisionId = null;
    }

    public function markAttendance(int $studentId, string $status): void
    {
        if (! in_array($status, ['present', 'absent', 'late', 'half_day', 'on_leave'], true)) {
            return;
        }

        $student = Student::find($studentId);
        if (! $student) {
            return;
        }

        $schoolId = Auth::user()?->school_id ?? $student->school_id ?? School::query()->value('id');
        $academicYearId = $student->academic_year_id ?? AcademicYear::where('is_current', true)->value('id') ?? AcademicYear::query()->value('id');

        StudentAttendance::updateOrCreate(
            [
                'school_id' => $schoolId,
                'student_id' => $student->id,
                'date' => $this->attendanceDate ?: now()->toDateString(),
            ],
            [
                'academic_year_id' => $academicYearId,
                'standard_id' => $student->standard_id,
                'division_id' => $student->division_id,
                'status' => $status,
                'is_late' => $status === 'late',
                'marked_by' => Auth::id(),
                'remarks' => in_array($status, ['present', 'absent'], true) ? null : $this->reasonText,
            ]
        );

        $label = ucfirst(str_replace('_', ' ', $status));
        Notification::make()
            ->title("{$student->full_name} marked {$label}")
            ->success()
            ->send();
    }

    public function openReasonModal(int $studentId, string $status): void
    {
        if (! in_array($status, ['late', 'half_day', 'on_leave'], true)) {
            return;
        }

        $student = Student::find($studentId);
        if (! $student) {
            return;
        }

        $date = $this->attendanceDate ?: now()->toDateString();
        $existingRemark = StudentAttendance::query()
            ->where('student_id', $studentId)
            ->whereDate('date', $date)
            ->value('remarks');

        $this->reasonStudentId = $student->id;
        $this->reasonStudentName = $student->full_name;
        $this->reasonStatus = $status;
        $this->reasonText = (string) ($existingRemark ?? '');
        $this->reasonModalOpen = true;
    }

    public function saveReasonAttendance(): void
    {
        if (! $this->reasonStudentId) {
            return;
        }

        if (trim($this->reasonText) === '') {
            Notification::make()
                ->title('Please enter a reason.')
                ->danger()
                ->send();

            return;
        }

        $this->reasonText = trim($this->reasonText);
        $this->markAttendance($this->reasonStudentId, $this->reasonStatus);
        $this->closeReasonModal();
    }

    public function closeReasonModal(): void
    {
        $this->reasonModalOpen = false;
        $this->reasonStudentId = null;
        $this->reasonStudentName = '';
        $this->reasonText = '';
    }

    public function markFilteredAttendance(string $status): void
    {
        if (! in_array($status, ['present', 'absent'], true)) {
            return;
        }

        $students = $this->getFilteredStudents();
        $schoolId = Auth::user()?->school_id ?? School::query()->value('id');
        $fallbackYearId = AcademicYear::where('is_current', true)->value('id') ?? AcademicYear::query()->value('id');
        $date = $this->attendanceDate ?: now()->toDateString();

        foreach ($students as $student) {
            StudentAttendance::updateOrCreate(
                [
                    'school_id' => $student->school_id ?? $schoolId,
                    'student_id' => $student->id,
                    'date' => $date,
                ],
                [
                    'academic_year_id' => $student->academic_year_id ?? $fallbackYearId,
                    'standard_id' => $student->standard_id,
                    'division_id' => $student->division_id,
                    'status' => $status,
                    'is_late' => false,
                    'marked_by' => Auth::id(),
                ]
            );
        }

        $count = $students->count();
        Notification::make()
            ->title("Marked {$count} student(s) as " . ucfirst($status))
            ->success()
            ->send();
    }

    protected function getFilteredStudents(): Collection
    {
        return Student::query()
            ->with(['standard:id,name', 'division:id,name'])
            ->when($this->selectedStandardId, fn ($q, $sid) => $q->where('standard_id', $sid))
            ->when($this->selectedDivisionId, fn ($q, $did) => $q->where('division_id', $did))
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('admission_number', 'like', $term)
                        ->orWhere('roll_number', 'like', $term);
                });
            })
            ->orderBy('standard_id')
            ->orderBy('division_id')
            ->orderBy('roll_number')
            ->get();
    }

    public function getViewData(): array
    {
        $date = $this->attendanceDate ?: now()->toDateString();
        $students = $this->getFilteredStudents();

        $attendanceRecords = StudentAttendance::query()
            ->whereDate('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get(['student_id', 'status', 'remarks'])
            ->keyBy('student_id');

        $attendanceMap = $attendanceRecords->map(fn ($r) => $r->status);
        $remarksMap = $attendanceRecords->map(fn ($r) => $r->remarks);

        $standards = Standard::orderBy('sort_order')->get(['id', 'name']);
        $divisions = Division::query()
            ->when($this->selectedStandardId, fn ($q, $sid) => $q->where('standard_id', $sid))
            ->orderBy('name')
            ->get(['id', 'name', 'standard_id']);

        return [
            'students' => $students,
            'attendanceMap' => $attendanceMap,
            'remarksMap' => $remarksMap,
            'standards' => $standards,
            'divisions' => $divisions,
            'date' => $date,
        ];
    }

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
