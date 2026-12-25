<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\School;
use App\Services\ThemeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function __construct(private readonly ThemeService $themeService)
    {
    }

    public function show(Request $request): JsonResponse
    {
        $schoolId = null;

        if ($request->filled('school_code')) {
            $school = School::where('code', $request->string('school_code'))->first();
            if (! $school) {
                return response()->json(['message' => 'School not found.'], 404);
            }
            $schoolId = $school->id;
        } elseif ($request->user()) {
            $schoolId = $request->user()->school_id;
        }

        return response()->json([
            'school_id' => $schoolId,
            'theme' => $this->themeService->getThemeForSchool($schoolId),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'primary_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'danger_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'warning_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'info_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'success_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sidebar_bg_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sidebar_text_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_bg_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_text_color' => ['sometimes', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'default_theme_mode' => ['sometimes', 'in:light,dark,system'],
            'dark_mode_enabled' => ['sometimes', 'boolean'],
        ]);

        if ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null && ! $request->header('X-School-Id')) {
            $theme = $this->themeService->updateSystemTheme($validated);
            $schoolId = null;
        } else {
            $schoolId = $user->hasRole(UserRole::SuperAdmin) && $request->header('X-School-Id')
                ? (int) $request->header('X-School-Id')
                : $user->school_id;

            if (! $schoolId) {
                return response()->json(['message' => 'School context required.'], 422);
            }

            $theme = $this->themeService->updateSchoolTheme($schoolId, $validated);
        }

        AuditLog::create([
            'school_id' => $schoolId,
            'user_id' => $user->id,
            'action' => 'settings.theme_updated',
            'new_values' => $validated,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'Theme settings updated successfully.',
            'school_id' => $schoolId,
            'theme' => $theme,
        ]);
    }
}
