<?php

namespace Tests\Feature\Phase2;

use App\Models\User;
use Database\Seeders\DemoSchoolSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SystemSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicsAndSchoolsTest extends TestCase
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

    public function test_super_admin_can_crud_schools_but_school_admin_cannot(): void
    {
        $superAdmin = User::where('email', 'superadmin@gmail.com')->firstOrFail();
        $schoolAdmin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($schoolAdmin, 'sanctum')
            ->getJson('/api/v1/schools')
            ->assertForbidden();

        $create = $this->actingAs($superAdmin, 'sanctum')
            ->postJson('/api/v1/schools', [
                'name' => 'Sunrise High School',
                'code' => 'SHS001',
                'city' => 'Surat',
            ]);

        $create->assertCreated()
            ->assertJsonPath('data.code', 'SHS001');

        $schoolId = $create->json('data.id');

        $this->actingAs($superAdmin, 'sanctum')
            ->putJson("/api/v1/schools/{$schoolId}", ['city' => 'Vadodara'])
            ->assertOk()
            ->assertJsonPath('data.city', 'Vadodara');
    }

    public function test_school_admin_can_list_and_create_standards_divisions_and_subjects(): void
    {
        $schoolAdmin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $staff = User::where('email', 'schoolstaff@gmail.com')->firstOrFail();

        // Seeded 15 standards (Nursery, Jr. KG, Sr. KG, Std 1-12)
        $this->actingAs($schoolAdmin, 'sanctum')
            ->getJson('/api/v1/standards')
            ->assertOk()
            ->assertJsonCount(15, 'data');

        // Teacher cannot create standard
        $this->actingAs($staff, 'sanctum')
            ->postJson('/api/v1/standards', [
                'name' => 'Playgroup',
                'code' => 'PG',
                'sort_order' => 0,
            ])
            ->assertForbidden();

        // School Admin can create standard, division, subject
        $std = $this->actingAs($schoolAdmin, 'sanctum')
            ->postJson('/api/v1/standards', [
                'name' => 'Playgroup',
                'code' => 'PG',
                'sort_order' => 0,
            ])
            ->assertCreated();

        $stdId = $std->json('data.id');

        $this->actingAs($schoolAdmin, 'sanctum')
            ->postJson('/api/v1/divisions', [
                'standard_id' => $stdId,
                'name' => 'A',
                'capacity' => 25,
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'A');

        $this->actingAs($schoolAdmin, 'sanctum')
            ->postJson('/api/v1/subjects', [
                'standard_id' => $stdId,
                'name' => 'Drawing',
                'code' => 'DRAW',
                'type' => 'practical',
            ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'DRAW');
    }
}
