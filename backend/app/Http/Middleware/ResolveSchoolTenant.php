<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveSchoolTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $context = app(TenantContext::class);
        $context->reset();

        if (! $user) {
            return $next($request);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Your account is inactive.'], 403);
        }

        if ($user->hasRole(UserRole::SuperAdmin)) {
            $headerSchoolId = $request->header('X-School-Id');
            if ($headerSchoolId !== null && is_numeric($headerSchoolId)) {
                $context->setSchoolId((int) $headerSchoolId);
            } else {
                $context->bypass(true);
            }

            return $next($request);
        }

        if ($user->school_id === null) {
            return response()->json(['message' => 'User is not assigned to any school.'], 403);
        }

        $school = $user->school;
        if (! $school || ! $school->is_active) {
            return response()->json(['message' => 'This school is currently inactive.'], 403);
        }

        // Prevent cross-tenant header spoofing
        $requestedSchoolId = $request->header('X-School-Id');
        if ($requestedSchoolId !== null && (int) $requestedSchoolId !== (int) $user->school_id) {
            return response()->json(['message' => 'Forbidden: cross-school access denied.'], 403);
        }

        $context->setSchoolId((int) $user->school_id);
        $currentYear = $school->currentAcademicYear();
        if ($currentYear) {
            $context->setAcademicYearId((int) $currentYear->id);
        }

        return $next($request);
    }
}
