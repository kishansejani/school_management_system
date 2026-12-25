<?php

namespace App\Filament\Resources\Families\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\Families\FamilyResource;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CreateFamily extends CreateRecord
{
    protected static string $resource = FamilyResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $schoolId = Auth::user()?->school_id ?? \App\Models\School::query()->value('id');
        $parents = $data['parents'] ?? [];
        $primary = $parents[0] ?? [];

        $fullName = trim(($primary['first_name'] ?? '') . ' ' . ($primary['last_name'] ?? ''));
        if ($fullName === '') {
            $fullName = $data['family_name'] ?? 'Family Account';
        }

        $email = $primary['email'] ?? ('family_' . uniqid() . '@school.local');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'school_id' => $schoolId,
                'name' => $fullName,
                'phone' => $primary['cell_phone'] ?? ($data['home_phone'] ?? null),
                'role' => UserRole::Parent->value,
                'password' => Hash::make($primary['password'] ?? 'admin@123'),
                'is_active' => true,
            ]
        );

        $addressParts = array_filter([
            $data['street_address'] ?? null,
            $data['apartment_unit'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['zip_code'] ?? null,
            $data['country'] ?? null,
        ]);
        $formattedAddress = implode(', ', $addressParts);

        $emergency = $data['emergency_contacts'][0]['cell_phone'] ?? ($primary['cell_phone'] ?? null);

        $family = ParentProfile::create([
            'school_id' => $schoolId,
            'user_id' => $user->id,
            'family_name' => $data['family_name'] ?? $fullName,
            'occupation' => $primary['occupation'] ?? null,
            'emergency_contact' => $emergency,
            'address' => $formattedAddress ?: null,
            'metadata' => [
                'family_nickname' => $data['family_nickname'] ?? null,
                'account_number' => $data['account_number'] ?? null,
                'home_phone' => $data['home_phone'] ?? null,
                'account_status' => $data['account_status'] ?? 'active',
                'account_type' => $data['account_type'] ?? 'regular',
                'primary_language' => $data['primary_language'] ?? 'english',
                'waive_processing_fees' => (bool) ($data['waive_processing_fees'] ?? false),
                'street_address' => $data['street_address'] ?? null,
                'apartment_unit' => $data['apartment_unit'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'zip_code' => $data['zip_code'] ?? null,
                'country' => $data['country'] ?? 'India',
                'parents' => $parents,
                'relatives' => $data['relatives'] ?? [],
                'emergency_contacts' => $data['emergency_contacts'] ?? [],
                'paper_statement' => (bool) ($data['paper_statement'] ?? false),
                'auto_pay' => (bool) ($data['auto_pay'] ?? false),
                'statement_send_to' => $data['statement_send_to'] ?? 'follow_school',
                'statement_deliver_by' => $data['statement_deliver_by'] ?? 'follow_school',
                'statement_language' => $data['statement_language'] ?? 'follow_school',
                'statement_email_target' => $data['statement_email_target'] ?? 'main_email',
                'statement_note' => $data['statement_note'] ?? null,
                'billing_same_as_mailing' => (bool) ($data['billing_same_as_mailing'] ?? true),
                'billing_address' => $data['billing_address'] ?? null,
            ],
        ]);

        foreach ($data['students_list'] ?? [] as $idx => $stu) {
            if (empty($stu['first_name']) || empty($stu['last_name'])) {
                continue;
            }
            $adm = $stu['admission_number'] ?: ('STU-' . date('Y') . '-' . $family->id . '-' . ($idx + 1));
            $student = Student::create([
                'school_id' => $schoolId,
                'academic_year_id' => $stu['academic_year_id'],
                'standard_id' => $stu['standard_id'],
                'division_id' => $stu['division_id'],
                'admission_number' => $adm,
                'roll_number' => $stu['roll_number'] ?? null,
                'first_name' => $stu['first_name'],
                'last_name' => $stu['last_name'],
                'dob' => $stu['dob'] ?? null,
                'gender' => $stu['gender'] ?? 'male',
                'blood_group' => $stu['blood_group'] ?? null,
                'emergency_contact' => $emergency,
                'address' => ! empty($stu['use_family_address']) ? ($formattedAddress ?: null) : ($stu['address'] ?? null),
                'admission_date' => now()->toDateString(),
                'status' => $stu['status'] ?? 'active',
            ]);

            $family->students()->syncWithoutDetaching([
                $student->id => [
                    'relationship' => $primary['relationship'] ?? 'Parent',
                    'is_primary' => true,
                ],
            ]);
        }

        return $family;
    }
}
