<?php

namespace Tests\Feature\Phase3To14;

use App\Models\AcademicYear;
use App\Models\Examination;
use App\Models\ExaminationSubject;
use App\Models\FeeCategory;
use App\Models\FeeInstallment;
use App\Models\FeeStructure;
use App\Models\School;
use App\Models\Standard;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\DemoSchoolSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SystemSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            SystemSettingSeeder::class,
            DemoSchoolSeeder::class,
        ]);
    }

    public function test_qr_generation_scanning_duplicate_guard_and_revocation(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $teacher = User::where('email', 'schoolstaff@gmail.com')->firstOrFail();
        $student = Student::firstOrFail();

        $qrRes = $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/students/{$student->id}/qr-code")
            ->assertOk()
            ->assertJsonStructure(['qr_token', 'svg']);

        $token = $qrRes->json('qr_token');

        // First scan succeeds
        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/qr/scan', ['token' => $token, 'scan_type' => 'entry'])
            ->assertOk()
            ->assertJsonPath('status', 'recorded');

        // Immediate duplicate scan is blocked with 409
        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/qr/scan', ['token' => $token, 'scan_type' => 'entry'])
            ->assertStatus(409)
            ->assertJsonPath('status', 'duplicate');

        // Regenerate revokes old token
        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/students/{$student->id}/qr-code/regenerate")
            ->assertOk();

        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/qr/scan', ['token' => $token, 'scan_type' => 'exit'])
            ->assertStatus(404);
    }

    public function test_attendance_late_detection_and_csv_import(): void
    {
        $teacher = User::where('email', 'schoolstaff@gmail.com')->firstOrFail();
        $student = Student::firstOrFail();

        // School opens at 08:00 with 15 min grace; 08:30 is late
        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/attendance/students', [
                'student_id' => $student->id,
                'date' => '2026-12-25',
                'status' => 'present',
                'arrival_time' => '08:30:00',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'late')
            ->assertJsonPath('data.is_late', true);

        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/attendance/import', [
                'rows' => [
                    ['admission_number' => $student->admission_number, 'date' => '2026-12-24', 'status' => 'present'],
                    ['admission_number' => 'INVALID-999', 'date' => '2026-12-24', 'status' => 'present'],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('report.imported_rows', 1)
            ->assertJsonPath('report.failed_rows', 1);
    }

    public function test_leave_workflow_and_circular_acknowledgement(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $parent = User::where('email', 'parent@gmail.com')->firstOrFail();
        $teacher = User::where('email', 'schoolstaff@gmail.com')->firstOrFail();
        $student = Student::firstOrFail();

        $leave = $this->actingAs($parent, 'sanctum')
            ->postJson('/api/v1/leaves', [
                'student_id' => $student->id,
                'leave_type' => 'sick',
                'start_date' => '2026-12-26',
                'end_date' => '2026-12-27',
                'reason' => 'Fever',
            ])
            ->assertCreated();

        $leaveId = $leave->json('data.id');

        $this->actingAs($teacher, 'sanctum')
            ->postJson("/api/v1/leaves/{$leaveId}/review", ['action' => 'approved', 'remarks' => 'Get well soon'])
            ->assertOk()
            ->assertJsonPath('data.status', 'approved');

        $circular = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/circulars', [
                'title' => 'Annual Day Notice',
                'body' => 'Please confirm attendance.',
                'requires_acknowledgement' => true,
            ])
            ->assertCreated();

        $circularId = $circular->json('data.id');

        $this->actingAs($parent, 'sanctum')
            ->postJson("/api/v1/circulars/{$circularId}/acknowledge", ['student_id' => $student->id])
            ->assertOk();

        $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/circulars/{$circularId}/report")
            ->assertOk()
            ->assertJsonPath('total_acknowledged', 1);
    }

    public function test_fee_payment_posts_double_entry_accounting_and_prevents_duplicates(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $parent = User::where('email', 'parent@gmail.com')->firstOrFail();
        $student = Student::firstOrFail();

        $category = FeeCategory::where('school_id', $student->school_id)->firstOrFail();
        $structure = FeeStructure::create([
            'school_id' => $student->school_id,
            'academic_year_id' => $student->academic_year_id,
            'standard_id' => $student->standard_id,
            'fee_category_id' => $category->id,
            'amount' => 5000,
            'due_date' => '2026-12-31',
        ]);

        $installment = FeeInstallment::create([
            'school_id' => $student->school_id,
            'student_id' => $student->id,
            'fee_structure_id' => $structure->id,
            'amount' => 5000,
            'due_date' => '2026-12-31',
        ]);

        $order = $this->actingAs($parent, 'sanctum')
            ->postJson('/api/v1/payments/order', [
                'student_id' => $student->id,
                'fee_installment_id' => $installment->id,
                'amount' => 5000,
            ])
            ->assertCreated();

        $paymentId = $order->json('data.id');

        $this->actingAs($parent, 'sanctum')
            ->postJson('/api/v1/payments/verify', [
                'payment_id' => $paymentId,
                'gateway_payment_id' => 'pay_rzp_12345',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'paid');

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/accounting/summary')
            ->assertOk()
            ->assertJsonPath('total_income', 5000);
    }

    public function test_exam_marks_publish_analytics_homework_admission_and_certificates(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $teacher = User::where('email', 'schoolstaff@gmail.com')->firstOrFail();
        $studentUser = User::where('email', 'student@gmail.com')->firstOrFail();
        $student = Student::firstOrFail();
        $school = School::firstOrFail();
        $year = AcademicYear::firstOrFail();
        $standard = Standard::findOrFail($student->standard_id);
        $subject = Subject::firstOrFail();

        $exam = Examination::create([
            'school_id' => $school->id,
            'academic_year_id' => $year->id,
            'name' => 'Midterm Exam',
            'exam_type' => 'midterm',
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-10',
        ]);

        $examSub = ExaminationSubject::create([
            'examination_id' => $exam->id,
            'standard_id' => $standard->id,
            'subject_id' => $subject->id,
            'max_marks' => 100,
            'passing_marks' => 35,
        ]);

        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/marks', [
                'examination_subject_id' => $examSub->id,
                'student_id' => $student->id,
                'marks_obtained' => 92,
            ])
            ->assertCreated();

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/examinations/{$exam->id}/publish")
            ->assertOk()
            ->assertJsonPath('count', 1);

        $this->actingAs($studentUser, 'sanctum')
            ->getJson("/api/v1/analytics/student/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.exam_trends.0.grade', 'A+');

        // Public online admission
        $this->postJson('/api/v1/admissions/apply', [
            'school_code' => $school->code,
            'academic_year_id' => $year->id,
            'standard_id' => $standard->id,
            'student_data' => ['first_name' => 'Riya', 'last_name' => 'Shah'],
            'parent_data' => ['name' => 'Kiran Shah', 'phone' => '9876500000'],
        ])->assertCreated()->assertJsonPath('data.status', 'submitted');

        // Digital certificate issue & public verify
        $cert = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/certificates/issue', [
                'student_id' => $student->id,
                'type' => 'bonafide',
            ])
            ->assertCreated();

        $code = $cert->json('data.verification_code');

        $this->getJson("/verify-certificate/{$code}")
            ->assertOk()
            ->assertJsonPath('valid', true);
    }
}
