<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case SchoolAdmin = 'school_admin';
    case Principal = 'principal';
    case Teacher = 'teacher';
    case Parent = 'parent';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::SchoolAdmin => 'School Admin',
            self::Principal => 'Principal',
            self::Teacher => 'Teacher',
            self::Parent => 'Parent',
            self::Student => 'Student',
        };
    }

    public function isStaff(): bool
    {
        return in_array($this, [self::SchoolAdmin, self::Principal, self::Teacher], true);
    }
}
