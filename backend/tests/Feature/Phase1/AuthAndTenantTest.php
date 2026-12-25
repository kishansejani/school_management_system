<?php

namespace Tests\Feature\Phase1;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\School;
use App\Models\User;
use Database\Seeders\DemoSchoolSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SystemSettingSeeder;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AuthAndTenantTest extends TestCase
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

    public function test_root_redirects_to_admin_login(): void
    {
        $this->get('/')
            ->assertRedirect('/admin');
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('app', 'School Management System')
            ->assertJsonPath('status', 'ok');
    }

    public function test_public_theme_endpoint_returns_school_colors(): void
    {
        $this->getJson('/api/v1/theme?school_code=JCS001')
            ->assertOk()
            ->assertJsonPath('theme.primary_color', '#0F172A')
            ->assertJsonPath('theme.dark_mode_enabled', true);
    }

    public function test_user_can_login_fetch_profile_update_fcm_and_logout(): void
    {
        $login = $this->postJson('/api/v1/auth/login', [
            'login' => 'admin@gmail.com',
            'password' => 'admin@123',
            'school_code' => 'JCS001',
            'device_name' => 'phpunit',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'user', 'theme'])
            ->assertJsonPath('user.role', 'school_admin')
            ->assertJsonPath('user.school.code', 'JCS001');

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@gmail.com')
            ->assertJsonPath('academic_year.name', '2026-2027');

        $this->withToken($token)
            ->putJson('/api/v1/auth/fcm-token', ['fcm_token' => 'fcm-test-token-123'])
            ->assertOk();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@gmail.com',
            'fcm_token' => 'fcm-test-token-123',
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();
    }

    public function test_school_admin_can_update_theme_colors_but_teacher_cannot(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $teacher = User::where('email', 'schoolstaff@gmail.com')->firstOrFail();

        $this->actingAs($teacher, 'sanctum')
            ->putJson('/api/v1/school/theme', ['primary_color' => '#112233'])
            ->assertForbidden();

        $this->actingAs($admin, 'sanctum')
            ->putJson('/api/v1/school/theme', [
                'primary_color' => '#FF5733',
                'sidebar_bg_color' => '#0B132B',
            ])
            ->assertOk()
            ->assertJsonPath('theme.primary_color', '#FF5733')
            ->assertJsonPath('theme.sidebar_bg_color', '#0B132B');

        $this->getJson('/api/v1/theme?school_code=JCS001')
            ->assertOk()
            ->assertJsonPath('theme.primary_color', '#FF5733');
    }

    public function test_cross_school_header_spoofing_is_blocked(): void
    {
        $otherSchool = School::create([
            'name' => 'Other School',
            'code' => 'OTH001',
            'slug' => 'other-school',
            'is_active' => true,
        ]);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($admin, 'sanctum')
            ->withHeader('X-School-Id', (string) $otherSchool->id)
            ->getJson('/api/v1/auth/me')
            ->assertForbidden();
    }

    public function test_inactive_school_cannot_login(): void
    {
        $school = School::create([
            'name' => 'Inactive School',
            'code' => 'INA001',
            'slug' => 'inactive-school',
            'is_active' => false,
        ]);

        $role = Role::where('name', UserRole::SchoolAdmin->value)->firstOrFail();

        User::create([
            'school_id' => $school->id,
            'role_id' => $role->id,
            'name' => 'Inactive Admin',
            'email' => 'inactive@ina001.test',
            'password' => Hash::make('admin@123'),
            'is_active' => true,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'login' => 'inactive@ina001.test',
            'password' => 'admin@123',
            'school_code' => 'INA001',
        ])->assertForbidden();
    }

    public function test_filament_admin_login_succeeds_for_super_admin_and_school_admin(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'superadmin@gmail.com',
                'password' => 'admin@123',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect();

        auth()->logout();

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'admin@gmail.com',
                'password' => 'admin@123',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect();
    }
}
