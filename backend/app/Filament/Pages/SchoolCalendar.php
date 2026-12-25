<?php

namespace App\Filament\Pages;

use App\Models\CalendarEvent;
use App\Models\Holiday;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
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

    public string $eventTitle = '';

    public string $eventType = 'event';

    public ?string $eventDate = null;

    public function mount(): void
    {
        $this->year = (int) now()->year;
        $this->month = (int) now()->month;
        $this->eventDate = now()->toDateString();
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

    public function addEvent(): void
    {
        if (trim($this->eventTitle) === '' || ! $this->eventDate) {
            return;
        }

        CalendarEvent::create([
            'school_id' => Auth::user()?->school_id ?? 1,
            'title' => trim($this->eventTitle),
            'event_type' => $this->eventType,
            'start_datetime' => $this->eventDate . ' 09:00:00',
            'end_datetime' => $this->eventDate . ' 17:00:00',
            'is_published' => true,
        ]);

        $this->eventTitle = '';
        Notification::make()->title('Event Added to Calendar')->success()->send();
    }

    public function getViewData(): array
    {
        $startOfMonth = Carbon::create($this->year, $this->month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $startPadding = $startOfMonth->dayOfWeek; // 0 = Sun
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
