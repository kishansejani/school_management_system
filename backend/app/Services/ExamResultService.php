<?php

namespace App\Services;

use App\Models\Examination;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class ExamResultService
{
    public function publishResults(Examination $examination): array
    {
        $subjects = $examination->subjects()->get()->keyBy('id');
        $grades = Grade::where('school_id', $examination->school_id)->orderByDesc('min_percentage')->get();

        $marksByStudent = Mark::whereIn('examination_subject_id', $subjects->keys())
            ->get()
            ->groupBy('student_id');

        $results = [];

        DB::transaction(function () use ($examination, $subjects, $grades, $marksByStudent, &$results) {
            foreach ($marksByStudent as $studentId => $studentMarks) {
                $totalMax = 0;
                $totalObtained = 0;
                $passed = true;

                foreach ($studentMarks as $mark) {
                    $examSub = $subjects->get($mark->examination_subject_id);
                    if (! $examSub) {
                        continue;
                    }
                    $totalMax += (float) $examSub->max_marks;
                    $obtained = $mark->is_absent ? 0 : (float) $mark->marks_obtained;
                    $totalObtained += $obtained;

                    if ($mark->is_absent || $obtained < (float) $examSub->passing_marks) {
                        $passed = false;
                    }
                }

                $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0;
                $gradeName = $grades->first(fn ($g) => $percentage >= $g->min_percentage && $percentage <= $g->max_percentage)?->name ?? ($passed ? 'P' : 'F');

                $results[] = Result::updateOrCreate(
                    ['examination_id' => $examination->id, 'student_id' => $studentId],
                    [
                        'school_id' => $examination->school_id,
                        'total_marks' => $totalMax,
                        'obtained_marks' => $totalObtained,
                        'percentage' => $percentage,
                        'grade' => $gradeName,
                        'status' => $passed ? 'pass' : 'fail',
                    ]
                );
            }

            // Assign ranks ordered by percentage desc
            $ranked = Result::where('examination_id', $examination->id)
                ->orderByDesc('percentage')
                ->get();

            foreach ($ranked as $idx => $res) {
                $res->update(['rank' => $idx + 1]);
            }

            $examination->update(['is_published' => true]);
        });

        return $results;
    }

    public function getStudentAnalytics(Student $student): array
    {
        $results = Result::with('examination')
            ->where('student_id', $student->id)
            ->orderBy('created_at')
            ->get();

        $subjectMarks = Mark::with('examinationSubject.subject', 'examinationSubject.examination')
            ->where('student_id', $student->id)
            ->get();

        return [
            'student' => $student->load(['standard', 'division']),
            'exam_trends' => $results->map(fn ($r) => [
                'exam_name' => $r->examination?->name,
                'percentage' => (float) $r->percentage,
                'grade' => $r->grade,
                'rank' => $r->rank,
                'status' => $r->status,
            ]),
            'subject_performance' => $subjectMarks->groupBy('examinationSubject.subject.name')->map(function ($items, $subjectName) {
                $avg = $items->avg(function ($m) {
                    $max = (float) ($m->examinationSubject?->max_marks ?: 100);

                    return $max > 0 ? (((float) $m->marks_obtained) / $max) * 100 : 0;
                });

                return [
                    'subject' => $subjectName,
                    'average_percentage' => round((float) $avg, 2),
                ];
            })->values(),
        ];
    }
}
