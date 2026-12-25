<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => UserRole::SuperAdmin->value, 'display_name' => 'Super Admin', 'description' => 'Platform-wide administrator across all schools'],
            ['name' => UserRole::SchoolAdmin->value, 'display_name' => 'School Admin', 'description' => 'Complete school ERP administrator'],
            ['name' => UserRole::Principal->value, 'display_name' => 'Principal', 'description' => 'School-wide academic and administrative head'],
            ['name' => UserRole::Teacher->value, 'display_name' => 'Teacher', 'description' => 'Class and subject teacher'],
            ['name' => UserRole::Parent->value, 'display_name' => 'Parent', 'description' => 'Parent or guardian of enrolled students'],
            ['name' => UserRole::Student->value, 'display_name' => 'Student', 'description' => 'Enrolled student'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }

        $permissions = [
            ['name' => 'schools.manage', 'display_name' => 'Manage Schools', 'module' => 'schools'],
            ['name' => 'settings.manage', 'display_name' => 'Manage Settings & Theme Colors', 'module' => 'settings'],
            ['name' => 'users.manage', 'display_name' => 'Manage Users', 'module' => 'users'],
            ['name' => 'students.manage', 'display_name' => 'Manage Students', 'module' => 'students'],
            ['name' => 'attendance.mark', 'display_name' => 'Mark Attendance', 'module' => 'attendance'],
            ['name' => 'attendance.view', 'display_name' => 'View Attendance', 'module' => 'attendance'],
            ['name' => 'leaves.approve', 'display_name' => 'Approve Leaves', 'module' => 'leaves'],
            ['name' => 'leaves.apply', 'display_name' => 'Apply for Leave', 'module' => 'leaves'],
            ['name' => 'fees.manage', 'display_name' => 'Manage Fees & Payments', 'module' => 'fees'],
            ['name' => 'accounting.manage', 'display_name' => 'Manage School Accounting', 'module' => 'accounting'],
            ['name' => 'exams.manage', 'display_name' => 'Manage Exams & Marks', 'module' => 'exams'],
            ['name' => 'homework.manage', 'display_name' => 'Manage Homework', 'module' => 'homework'],
            ['name' => 'circulars.manage', 'display_name' => 'Manage Circulars', 'module' => 'circulars'],
            ['name' => 'circulars.acknowledge', 'display_name' => 'Acknowledge Circulars', 'module' => 'circulars'],
            ['name' => 'certificates.manage', 'display_name' => 'Issue & Cancel Certificates', 'module' => 'certificates'],
            ['name' => 'admissions.manage', 'display_name' => 'Manage Admissions', 'module' => 'admissions'],
            ['name' => 'qr.scan', 'display_name' => 'Scan Student QR Codes', 'module' => 'qr'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(['name' => $perm['name']], $perm);
        }

        $allPermissionIds = Permission::pluck('id', 'name');

        $roleMap = [
            UserRole::SchoolAdmin->value => $allPermissionIds->except(['schools.manage'])->values()->all(),
            UserRole::Principal->value => $allPermissionIds->only([
                'attendance.view', 'leaves.approve', 'exams.manage', 'circulars.manage', 'admissions.manage', 'certificates.manage',
            ])->values()->all(),
            UserRole::Teacher->value => $allPermissionIds->only([
                'attendance.mark', 'attendance.view', 'leaves.approve', 'exams.manage', 'homework.manage', 'qr.scan',
            ])->values()->all(),
            UserRole::Parent->value => $allPermissionIds->only([
                'attendance.view', 'leaves.apply', 'circulars.acknowledge',
            ])->values()->all(),
            UserRole::Student->value => $allPermissionIds->only([
                'attendance.view',
            ])->values()->all(),
        ];

        foreach ($roleMap as $roleName => $permIds) {
            $role = Role::where('name', $roleName)->first();
            $role?->permissions()->sync($permIds);
        }
    }
}
