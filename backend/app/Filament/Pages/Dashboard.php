<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use App\Models\AdmissionApplication;
use App\Models\Expense;
use App\Models\FeeInstallment;
use App\Models\LeaveApplication;
use App\Models\LibraryBook;
use App\Models\ParentProfile;
use App\Models\Payment;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard';

    protected string $view = 'filament.pages.dashboard';

    public function getViewData(): array
    {
        $user = Auth::user();
        $schoolId = $user?->school_id ?? School::query()->value('id');
        $schoolName = School::where('id', $schoolId)->value('name') ?? 'School Management System';
        $activeYear = AcademicYear::where('is_current', true)->value('name') ?? date('Y') . '-' . (date('Y') + 1);

        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        $totalStudents = Student::where('status', 'active')->count();
        $totalFamilies = ParentProfile::count();
        $pendingLeaves = LeaveApplication::where('status', 'pending')->count();
        $pendingAdmissions = AdmissionApplication::whereIn('status', ['submitted', 'under_review'])->count();
        $totalBooks = LibraryBook::count();

        $installmentBilled = (float) FeeInstallment::sum('amount');
        $installmentPaid = (float) FeeInstallment::sum('paid_amount');
        $directPaid = (float) Payment::where('status', 'paid')->sum('total_amount');
        $directBilled = (float) Payment::whereIn('status', ['pending', 'paid'])->sum('total_amount');

        $totalBilled = $installmentBilled > 0 ? $installmentBilled : $directBilled;
        $totalPaid = max($installmentPaid, $directPaid);
        $totalOutstanding = max(0, $totalBilled - $totalPaid);
        $paidPct = $totalBilled > 0 ? min(100, round(($totalPaid / $totalBilled) * 100)) : 0;

        $overdueInstallments = FeeInstallment::with('student')
            ->whereColumn('paid_amount', '<', 'amount')
            ->whereDate('due_date', '<', today())
            ->get();

        $overdueCount = $overdueInstallments->count();
        $age1_30 = 0.0;
        $age31_60 = 0.0;
        $age61_90 = 0.0;
        $age90Plus = 0.0;

        foreach ($overdueInstallments as $inst) {
            $bal = max(0, (float) $inst->amount - (float) $inst->paid_amount);
            $days = $inst->due_date ? Carbon::parse($inst->due_date)->diffInDays(today()) : 0;
            if ($days <= 30) {
                $age1_30 += $bal;
            } elseif ($days <= 60) {
                $age31_60 += $bal;
            } elseif ($days <= 90) {
                $age61_90 += $bal;
            } else {
                $age90Plus += $bal;
            }
        }

        $topOverdue = $overdueInstallments
            ->groupBy('student_id')
            ->map(function ($items) {
                $student = $items->first()->student;
                $bal = $items->sum(fn ($i) => max(0, (float) $i->amount - (float) $i->paid_amount));

                return [
                    'name' => $student?->full_name ?? 'Student #' . $items->first()->student_id,
                    'balance' => $bal,
                ];
            })
            ->sortByDesc('balance')
            ->take(4)
            ->values();

        $todayPayments = (float) Payment::where('status', 'paid')->whereDate('paid_at', today())->sum('total_amount');
        $pendingPaymentsCount = Payment::where('status', 'pending')->count();
        $totalExpenses = (float) Expense::sum('amount');

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthDue = (float) FeeInstallment::whereBetween('due_date', [$monthStart, $monthEnd])->sum('amount');
        $monthPaid = (float) Payment::where('status', 'paid')->whereBetween('paid_at', [$monthStart, $monthEnd])->sum('total_amount');
        $monthPct = $monthDue > 0 ? min(100, round(($monthPaid / $monthDue) * 100)) : ($monthPaid > 0 ? 100 : 0);

        $recentPayments = Payment::with('student')
            ->where('status', 'paid')
            ->latest('paid_at')
            ->take(4)
            ->get();

        $attendanceTodayPresent = StudentAttendance::whereDate('date', today())->whereIn('status', ['present', 'late'])->count();
        $attendanceTodayTotal = StudentAttendance::whereDate('date', today())->count();

        // Monthly chart (last 6 months)
        $monthlySeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $ms = $m->copy()->startOfMonth();
            $me = $m->copy()->endOfMonth();
            $due = (float) FeeInstallment::whereBetween('due_date', [$ms, $me])->sum('amount');
            $col = (float) Payment::where('status', 'paid')->whereBetween('paid_at', [$ms, $me])->sum('total_amount');
            $monthlySeries[] = [
                'label' => $m->format('M'),
                'due' => $due,
                'collected' => $col,
            ];
        }

        return [
            'userName' => $user?->name ?? 'Admin',
            'greeting' => $greeting,
            'schoolName' => $schoolName,
            'activeYear' => $activeYear,
            'totalStudents' => $totalStudents,
            'totalFamilies' => $totalFamilies,
            'pendingLeaves' => $pendingLeaves,
            'pendingAdmissions' => $pendingAdmissions,
            'totalBooks' => $totalBooks,
            'totalBilled' => $totalBilled,
            'totalPaid' => $totalPaid,
            'totalOutstanding' => $totalOutstanding,
            'paidPct' => $paidPct,
            'overdueCount' => $overdueCount,
            'age1_30' => $age1_30,
            'age31_60' => $age31_60,
            'age61_90' => $age61_90,
            'age90Plus' => $age90Plus,
            'topOverdue' => $topOverdue,
            'todayPayments' => $todayPayments,
            'pendingPaymentsCount' => $pendingPaymentsCount,
            'totalExpenses' => $totalExpenses,
            'monthDue' => $monthDue,
            'monthPaid' => $monthPaid,
            'monthPct' => $monthPct,
            'recentPayments' => $recentPayments,
            'attendanceTodayPresent' => $attendanceTodayPresent,
            'attendanceTodayTotal' => $attendanceTodayTotal,
            'monthlySeries' => $monthlySeries,
        ];
    }
}
