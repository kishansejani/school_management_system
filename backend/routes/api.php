<?php

use App\Http\Controllers\Api\V1\AcademicYearController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DivisionController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\SchoolController;
use App\Http\Controllers\Api\V1\StandardController;
use App\Http\Controllers\Api\V1\SubjectController;
use App\Http\Controllers\Api\V1\ThemeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/health', HealthController::class);
    Route::get('/theme', [ThemeController::class, 'show']);

    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    });

    Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::put('/fcm-token', [AuthController::class, 'updateFcmToken']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });

        Route::get('/school/theme', [ThemeController::class, 'show']);
        Route::put('/school/theme', [ThemeController::class, 'update'])
            ->middleware('role:super_admin,school_admin');

        // Phase 2: Super Admin Schools Management
        Route::apiResource('schools', SchoolController::class)
            ->middleware('role:super_admin');

        // Phase 2: School Academics (Read for all school users, Write for School Admin / Principal / Super Admin)
        Route::get('/academic-years', [AcademicYearController::class, 'index']);
        Route::get('/standards', [StandardController::class, 'index']);
        Route::get('/divisions', [DivisionController::class, 'index']);
        Route::get('/subjects', [SubjectController::class, 'index']);

        Route::middleware('role:super_admin,school_admin,principal')->group(function () {
            Route::post('/academic-years', [AcademicYearController::class, 'store']);
            Route::put('/academic-years/{academicYear}', [AcademicYearController::class, 'update']);
            Route::delete('/academic-years/{academicYear}', [AcademicYearController::class, 'destroy']);

            Route::post('/standards', [StandardController::class, 'store']);
            Route::put('/standards/{standard}', [StandardController::class, 'update']);
            Route::delete('/standards/{standard}', [StandardController::class, 'destroy']);

            Route::post('/divisions', [DivisionController::class, 'store']);
            Route::put('/divisions/{division}', [DivisionController::class, 'update']);
            Route::delete('/divisions/{division}', [DivisionController::class, 'destroy']);

            Route::post('/subjects', [SubjectController::class, 'store']);
            Route::put('/subjects/{subject}', [SubjectController::class, 'update']);
            Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy']);
        });
    });
});
