<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\School;
use App\Models\User;
use App\Services\ThemeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('id', 'name');

        // 1. Platform Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@junichat.test'],
            [
                'school_id' => null,
                'role_id' => $roles[UserRole::SuperAdmin->value],
                'name' => 'JuniChat Super Admin',
                'phone' => '9000000001',
                'password' => Hash::make('Password@123'),
                'is_active' => true,
            ]
        );

        // 2. Demo School
        $school = School::updateOrCreate(
            ['code' => 'JCS001'],
            [
                'name' => 'JuniChat International School',
                'slug' => 'junichat-international-school',
                'email' => 'info@jcs001.junichat.test',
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
            ['email' => 'admin@jcs001.junichat.test', 'name' => 'School Admin', 'role' => UserRole::SchoolAdmin->value, 'phone' => '9000000002'],
            ['email' => 'principal@jcs001.junichat.test', 'name' => 'School Principal', 'role' => UserRole::Principal->value, 'phone' => '9000000003'],
            ['email' => 'teacher@jcs001.junichat.test', 'name' => 'Demo Teacher', 'role' => UserRole::Teacher->value, 'phone' => '9000000004'],
            ['email' => 'parent@jcs001.junichat.test', 'name' => 'Demo Parent', 'role' => UserRole::Parent->value, 'phone' => '9000000005'],
            ['email' => 'student@jcs001.junichat.test', 'name' => 'Demo Student', 'role' => UserRole::Student->value, 'phone' => '9000000006'],
        ];

        foreach ($demoUsers as $item) {
            User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'school_id' => $school->id,
                    'role_id' => $roles[$item['role']],
                    'name' => $item['name'],
                    'phone' => $item['phone'],
                    'password' => Hash::make('Password@123'),
                    'is_active' => true,
                ]
            );
        }
    }
}
