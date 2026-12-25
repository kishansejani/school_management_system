<?php

namespace App\Filament\Pages;

use App\Models\CalendarEvent;
use App\Models\Holiday;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Illuminate\Support\Facades\Auth;

class SchoolCalendar extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar';

    protected static string|\UnitEnum|null $navigationGroup = 'Calendar & Notices';

    protected static ?string $navigationLabel = 'School Calendar';

    protected static ?string $title = 'School Calendar';

    protected string $view = 'filament.pages.school-calendar';

    public int $year;

    public int $month;

    public bool $editModalOpen = false;

    public ?int $editingEventId = null;

    public string $editTitle = '';

    public string $editEventType = 'event';

    public string $editStartDate = '';

    public string $editEndDate = '';

    public string $editDescription = '';

    public function mount(): void
    {
        $this->year = (int) now()->year;
        $this->month = (int) now()->month;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('add_event')
                ->label('Add Event')
                ->icon('heroicon-o-plus')
                ->modalHeading('Add Calendar Event')
                ->modalSubmitActionLabel('Add Event')
                ->modalWidth('2xl')
                ->form([
                    Grid::make(2)
                        ->schema([
                            TextInput::make('title')
                                ->label('Event Title')
                                ->required()
                                ->maxLength(255),
                            Select::make('event_type')
                                ->label('Event Type')
                                ->options([
                                    'event' => 'Event',
                                    'exam' => 'Exam',
                                    'ptm' => 'PTM',
                                    'sports' => 'Sports',
                                    'annual_function' => 'Annual Function',
                                    'other' => 'Other',
                                ])
                                ->default('event')
                                ->required(),
                            DatePicker::make('start_date')
                                ->label('Start Date')
                                ->default(now()->toDateString())
                                ->required(),
                            DatePicker::make('end_date')
                                ->label('End Date')
                                ->default(now()->toDateString())
                                ->required(),
                            Textarea::make('description')
                                ->label('Description')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),
                ])
                ->action(function (array $data): void {
                    CalendarEvent::create([
                        'school_id' => Auth::user()?->school_id ?? 1,
                        'title' => trim($data['title']),
                        'event_type' => $data['event_type'] ?? 'event',
                        'start_datetime' => $data['start_date'] . ' 09:00:00',
                        'end_datetime' => ($data['end_date'] ?? $data['start_date']) . ' 17:00:00',
                        'description' => $data['description'] ?? null,
                        'is_published' => true,
                    ]);

                    Notification::make()->title('Event Added to Calendar')->success()->send();
                }),
        ];
    }

    public function prevMonth(): void
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->year = $date->year;
        $this->month = $date->month;
    }

    public function nextMonth(): void
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->year = $date->year;
        $this->month = $date->month;
    }

    public function goToday(): void
    {
        $this->year = (int) now()->year;
        $this->month = (int) now()->month;
    }

    public function openEditEvent(int $eventId): void
    {
        $event = CalendarEvent::find($eventId);
        if (! $event) {
            return;
        }

        $this->editingEventId = $event->id;
        $this->editTitle = (string) $event->title;
        $this->editEventType = (string) ($event->event_type ?? 'event');
        $this->editStartDate = $event->start_datetime?->toDateString() ?? now()->toDateString();
        $this->editEndDate = $event->end_datetime?->toDateString() ?? $this->editStartDate;
        $this->editDescription = (string) ($event->description ?? '');
        $this->editModalOpen = true;
    }

    public function updateEvent(): void
    {
        if (! $this->editingEventId || trim($this->editTitle) === '') {
            return;
        }

        CalendarEvent::where('id', $this->editingEventId)->update([
            'title' => trim($this->editTitle),
            'event_type' => $this->editEventType,
            'start_datetime' => $this->editStartDate . ' 09:00:00',
            'end_datetime' => ($this->editEndDate ?: $this->editStartDate) . ' 17:00:00',
            'description' => trim($this->editDescription) !== '' ? trim($this->editDescription) : null,
        ]);

        $this->closeEditModal();
        Notification::make()->title('Event Updated')->success()->send();
    }

    public function deleteEvent(): void
    {
        if (! $this->editingEventId) {
            return;
        }

        CalendarEvent::where('id', $this->editingEventId)->delete();
        $this->closeEditModal();
        Notification::make()->title('Event Deleted')->success()->send();
    }

    public function closeEditModal(): void
    {
        $this->editModalOpen = false;
        $this->editingEventId = null;
        $this->editTitle = '';
        $this->editDescription = '';
    }

    public function getViewData(): array
    {
        $startOfMonth = Carbon::create($this->year, $this->month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $startPadding = $startOfMonth->dayOfWeek;
        $daysInMonth = $startOfMonth->daysInMonth;

        $holidays = Holiday::where('is_published', true)
            ->whereDate('start_date', '<=', $endOfMonth)
            ->whereDate('end_date', '>=', $startOfMonth)
            ->get();

        $events = CalendarEvent::where('is_published', true)
            ->whereDate('start_datetime', '<=', $endOfMonth)
            ->whereDate('end_datetime', '>=', $startOfMonth)
            ->get();

        return [
            'monthLabel' => $startOfMonth->format('F Y'),
            'startPadding' => $startPadding,
            'daysInMonth' => $daysInMonth,
            'year' => $this->year,
            'month' => $this->month,
            'holidays' => $holidays,
            'events' => $events,
        ];
    }
}
