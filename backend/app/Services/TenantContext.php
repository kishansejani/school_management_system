<?php

namespace App\Services;

class TenantContext
{
    private ?int $schoolId = null;

    private ?int $academicYearId = null;

    private bool $bypass = false;

    public function setSchoolId(?int $schoolId): void
    {
        $this->schoolId = $schoolId;
    }

    public function getSchoolId(): ?int
    {
        return $this->schoolId;
    }

    public function setAcademicYearId(?int $academicYearId): void
    {
        $this->academicYearId = $academicYearId;
    }

    public function getAcademicYearId(): ?int
    {
        return $this->academicYearId;
    }

    public function bypass(bool $state = true): void
    {
        $this->bypass = $state;
    }

    public function isBypassed(): bool
    {
        return $this->bypass;
    }

    public function reset(): void
    {
        $this->schoolId = null;
        $this->academicYearId = null;
        $this->bypass = false;
    }
}
