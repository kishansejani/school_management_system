<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\School;
use App\Models\User;
use App\Services\ThemeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly ThemeService $themeService)
    {
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'], // email or phone
            'password' => ['required', 'string'],
            'school_code' => ['nullable', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
            'fcm_token' => ['nullable', 'string', 'max:255'],
        ]);

        $school = null;
        if (! empty($validated['school_code'])) {
            $school = School::where('code', $validated['school_code'])->first();
            if (! $school) {
                return response()->json(['message' => 'Invalid school code.'], 404);
            }
            if (! $school->is_active) {
                return response()->json(['message' => 'This school is currently inactive.'], 403);
            }
        }

        $userQuery = User::with(['role', 'school'])
            ->where(function ($q) use ($validated) {
                $q->where('email', $validated['login'])
                    ->orWhere('phone', $validated['login']);
            });

        if ($school !== null) {
            $userQuery->where(function ($q) use ($school) {
                $q->where('school_id', $school->id)
                    ->orWhereHas('role', fn ($r) => $r->where('name', UserRole::SuperAdmin->value));
            });
        }

        $user = $userQuery->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Your account is inactive.'], 403);
        }

        if ($user->school_id !== null && $user->school && ! $user->school->is_active) {
            return response()->json(['message' => 'Your school is currently inactive.'], 403);
        }

        $updates = ['last_login_at' => now()];
        if (! empty($validated['fcm_token'])) {
            $updates['fcm_token'] = $validated['fcm_token'];
        }
        $user->update($updates);

        $token = $user->createToken($validated['device_name'] ?? 'api-client')->plainTextToken;

        AuditLog::create([
            'school_id' => $user->school_id,
            'user_id' => $user->id,
            'action' => 'auth.login',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
            'theme' => $this->themeService->getThemeForSchool($user->school_id),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['role', 'school']);

        return response()->json([
            'user' => $this->formatUser($user),
            'academic_year' => $user->school?->currentAcademicYear(),
            'theme' => $this->themeService->getThemeForSchool($user->school_id),
        ]);
    }

    public function updateFcmToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'fcm_token' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update(['fcm_token' => $validated['fcm_token']]);

        return response()->json(['message' => 'FCM token updated.']);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        AuditLog::create([
            'school_id' => $user->school_id,
            'user_id' => $user->id,
            'action' => 'auth.logout',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $user->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar_path' => $user->avatar_path,
            'role' => $user->role?->name,
            'role_label' => $user->role?->display_name,
            'school' => $user->school ? [
                'id' => $user->school->id,
                'name' => $user->school->name,
                'code' => $user->school->code,
                'logo_path' => $user->school->logo_path,
            ] : null,
        ];
    }
}
