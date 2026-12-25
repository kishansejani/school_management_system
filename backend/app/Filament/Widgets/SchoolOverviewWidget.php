<?php

namespace App\Filament\Widgets;

use App\Models\AdmissionApplication;
use App\Models\Circular;
use App\Models\Payment;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolOverviewWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();

        return [
            Stat::make('Total Students', (string) Student::where('status', 'active')->count())
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Total Teachers', (string) Teacher::where('is_active', true)->count())
                ->icon('heroicon-o-academic-cap')
                ->color('info'),
            Stat::make("Today's Present", (string) StudentAttendance::whereDate('date', $today)->whereIn('status', ['present', 'late'])->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('Fee Collection', '₹' . number_format((float) Payment::where('status', 'paid')->sum('total_amount'), 2))
                ->icon('heroicon-o-banknotes')
                ->color('success'),
            Stat::make('Pending Admissions', (string) AdmissionApplication::whereIn('status', ['submitted', 'under_review'])->count())
                ->icon('heroicon-o-document-text')
                ->color('warning'),
            Stat::make('Published Circulars', (string) Circular::whereNotNull('published_at')->count())
                ->icon('heroicon-o-megaphone')
                ->color('primary'),
        ];
    }
}
