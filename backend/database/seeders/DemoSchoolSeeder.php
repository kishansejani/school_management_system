<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Division;
use App\Models\Role;
use App\Models\School;
use App\Models\Standard;
use App\Models\Subject;
use App\Models\User;
use App\Services\ThemeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('id', 'name');
        $defaultPassword = Hash::make('admin@123');

        // 1. Platform Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'school_id' => null,
                'role_id' => $roles[UserRole::SuperAdmin->value],
                'name' => 'Super Admin',
                'phone' => '9000000001',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );

        // 2. Demo School
        $school = School::updateOrCreate(
            ['code' => 'JCS001'],
            [
                'name' => 'Demo Public School',
                'slug' => 'demo-public-school',
                'email' => 'admin@gmail.com',
                'phone' => '9876543210',
                'address' => '100 Education Avenue',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'country' => 'India',
                'is_active' => true,
                'subscription_plan' => 'enterprise',
                'opening_time' => '08:00:00',
                'late_grace_minutes' => 15,
            ]
        );

        // 3. Active Academic Year
        AcademicYear::withoutGlobalScopes()->updateOrCreate(
            ['school_id' => $school->id, 'name' => '2026-2027'],
            [
                'start_date' => '2026-04-01',
                'end_date' => '2027-03-31',
                'is_current' => true,
            ]
        );

        // 4. Default Dynamic Color Theme for Demo School
        app(ThemeService::class)->updateSchoolTheme($school->id, ThemeService::DEFAULT_THEME);

        // 5. Demo Users for Each School Role
        $demoUsers = [
            ['email' => 'admin@gmail.com', 'name' => 'School Admin', 'role' => UserRole::SchoolAdmin->value, 'phone' => '9000000002'],
            ['email' => 'principal@gmail.com', 'name' => 'School Principal', 'role' => UserRole::Principal->value, 'phone' => '9000000003'],
            ['email' => 'schoolstaff@gmail.com', 'name' => 'School Staff', 'role' => UserRole::Teacher->value, 'phone' => '9000000004'],
            ['email' => 'parent@gmail.com', 'name' => 'Demo Parent', 'role' => UserRole::Parent->value, 'phone' => '9000000005'],
            ['email' => 'student@gmail.com', 'name' => 'Demo Student', 'role' => UserRole::Student->value, 'phone' => '9000000006'],
        ];

        $teacherUserId = null;
        foreach ($demoUsers as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'school_id' => $school->id,
                    'role_id' => $roles[$item['role']],
                    'name' => $item['name'],
                    'phone' => $item['phone'],
                    'password' => $defaultPassword,
                    'is_active' => true,
                ]
            );
            if ($item['role'] === UserRole::Teacher->value) {
                $teacherUserId = $user->id;
            }
        }

        // 6. Standards (Nursery, Jr. KG, Sr. KG, Standard 1 to 12) & Divisions A, B
        $standards = [
            ['name' => 'Nursery', 'code' => 'NUR', 'sort_order' => 1],
            ['name' => 'Jr. KG', 'code' => 'JKG', 'sort_order' => 2],
            ['name' => 'Sr. KG', 'code' => 'SKG', 'sort_order' => 3],
        ];
        for ($i = 1; $i <= 12; $i++) {
            $standards[] = ['name' => "Standard {$i}", 'code' => "STD{$i}", 'sort_order' => $i + 3];
        }

        foreach ($standards as $stdData) {
            $standard = Standard::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'code' => $stdData['code']],
                [
                    'name' => $stdData['name'],
                    'sort_order' => $stdData['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach (['A', 'B'] as $divName) {
                Division::withoutGlobalScopes()->updateOrCreate(
                    ['school_id' => $school->id, 'standard_id' => $standard->id, 'name' => $divName],
                    [
                        'capacity' => 40,
                        'class_teacher_id' => $divName === 'A' ? $teacherUserId : null,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 7. Core Subjects
        $subjects = [
            ['name' => 'English', 'code' => 'ENG', 'type' => 'theory'],
            ['name' => 'Mathematics', 'code' => 'MATH', 'type' => 'theory'],
            ['name' => 'Science', 'code' => 'SCI', 'type' => 'both'],
            ['name' => 'Social Studies', 'code' => 'SST', 'type' => 'theory'],
            ['name' => 'Gujarati', 'code' => 'GUJ', 'type' => 'theory'],
            ['name' => 'Hindi', 'code' => 'HIN', 'type' => 'theory'],
            ['name' => 'Computer Science', 'code' => 'COMP', 'type' => 'both'],
        ];

        foreach ($subjects as $subData) {
            Subject::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'code' => $subData['code']],
                [
                    'name' => $subData['name'],
                    'type' => $subData['type'],
                    'is_active' => true,
                ]
            );
        }

        // 8. Sample Teacher, Parent, Student, Fee Categories, Chart of Accounts, Grades & Holiday
        $academicYear = AcademicYear::withoutGlobalScopes()->where('school_id', $school->id)->where('is_current', true)->first();
        $std1 = Standard::withoutGlobalScopes()->where('school_id', $school->id)->where('code', 'STD1')->first();
        $div1A = Division::withoutGlobalScopes()->where('standard_id', $std1?->id)->where('name', 'A')->first();

        if ($teacherUserId) {
            \App\Models\Teacher::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'user_id' => $teacherUserId],
                [
                    'employee_id' => 'TCH-001',
                    'qualification' => 'M.Sc., B.Ed.',
                    'specialization' => 'Mathematics',
                    'joining_date' => '2024-06-01',
                    'salary_base' => 35000,
                    'is_active' => true,
                ]
            );
        }

        $parentUser = User::where('email', 'parent@gmail.com')->first();
        $studentUser = User::where('email', 'student@gmail.com')->first();

        if ($parentUser && $studentUser && $academicYear && $std1 && $div1A) {
            $parentProfile = \App\Models\ParentProfile::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'user_id' => $parentUser->id],
                ['occupation' => 'Business', 'emergency_contact' => '9000000005', 'address' => 'Ahmedabad']
            );

            $student = \App\Models\Student::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'admission_number' => 'JCS-2026-0001'],
                [
                    'user_id' => $studentUser->id,
                    'academic_year_id' => $academicYear->id,
                    'standard_id' => $std1->id,
                    'division_id' => $div1A->id,
                    'roll_number' => '1',
                    'first_name' => 'Aarav',
                    'last_name' => 'Patel',
                    'gender' => 'male',
                    'admission_date' => '2026-04-01',
                    'status' => 'active',
                ]
            );

            $parentProfile->students()->syncWithoutDetaching([
                $student->id => ['relationship' => 'father', 'is_primary' => true],
            ]);

            app(\App\Services\QrCodeService::class)->getOrCreateForStudent($student);
        }

        foreach ([
            ['name' => 'Tuition Fee', 'code' => 'TUI'],
            ['name' => 'Admission Fee', 'code' => 'ADM'],
            ['name' => 'Examination Fee', 'code' => 'EXM'],
            ['name' => 'Transport Fee', 'code' => 'TRN'],
            ['name' => 'Library Fee', 'code' => 'LIB'],
        ] as $cat) {
            \App\Models\FeeCategory::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'code' => $cat['code']],
                ['name' => $cat['name']]
            );
        }

        foreach ([
            ['code' => '1001', 'name' => 'Cash & Bank', 'type' => 'asset'],
            ['code' => '4001', 'name' => 'Student Fee Income', 'type' => 'income'],
            ['code' => '5001', 'name' => 'Staff Salaries', 'type' => 'expense'],
            ['code' => '5002', 'name' => 'Utilities & Maintenance', 'type' => 'expense'],
        ] as $acc) {
            \App\Models\ChartOfAccount::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'code' => $acc['code']],
                ['name' => $acc['name'], 'type' => $acc['type']]
            );
        }

        foreach ([
            ['name' => 'A+', 'min_percentage' => 90, 'max_percentage' => 100, 'grade_point' => 10],
            ['name' => 'A', 'min_percentage' => 80, 'max_percentage' => 89.99, 'grade_point' => 9],
            ['name' => 'B', 'min_percentage' => 60, 'max_percentage' => 79.99, 'grade_point' => 8],
            ['name' => 'C', 'min_percentage' => 40, 'max_percentage' => 59.99, 'grade_point' => 6],
            ['name' => 'F', 'min_percentage' => 0, 'max_percentage' => 39.99, 'grade_point' => 0],
        ] as $grade) {
            \App\Models\Grade::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $school->id, 'name' => $grade['name']],
                $grade
            );
        }
    }
}
