<?php

use App\Http\Controllers\Api\V1\AcademicYearController;
use App\Http\Controllers\Api\V1\AccountingController;
use App\Http\Controllers\Api\V1\AdmissionCertificateController;
use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CalendarController;
use App\Http\Controllers\Api\V1\CircularController;
use App\Http\Controllers\Api\V1\CommunicationController;
use App\Http\Controllers\Api\V1\DivisionController;
use App\Http\Controllers\Api\V1\ExamController;
use App\Http\Controllers\Api\V1\FeePaymentController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\HomeworkTimetableController;
use App\Http\Controllers\Api\V1\LeaveController;
use App\Http\Controllers\Api\V1\QrCodeController;
use App\Http\Controllers\Api\V1\SchoolController;
use App\Http\Controllers\Api\V1\StandardController;
use App\Http\Controllers\Api\V1\StudentController;
use App\Http\Controllers\Api\V1\SubjectController;
use App\Http\Controllers\Api\V1\TeacherController;
use App\Http\Controllers\Api\V1\ThemeController;
use App\Http\Controllers\Api\V1\TransportLibraryController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public endpoints
    Route::get('/health', HealthController::class);
    Route::get('/theme', [ThemeController::class, 'show']);
    Route::post('/admissions/apply', [AdmissionCertificateController::class, 'submitAdmission']);
    Route::get('/certificates/verify/{code}', [AdmissionCertificateController::class, 'verifyCertificate']);

    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    });

    Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
        // Auth & Theme
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::put('/fcm-token', [AuthController::class, 'updateFcmToken']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });

        Route::get('/school/theme', [ThemeController::class, 'show']);
        Route::put('/school/theme', [ThemeController::class, 'update'])
            ->middleware('role:super_admin,school_admin');

        // Phase 2: Schools & Academics
        Route::apiResource('schools', SchoolController::class)->middleware('role:super_admin');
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

        // Phase 3: Students, Teachers & Assignments
        Route::get('/students', [StudentController::class, 'index']);
        Route::get('/students/{student}', [StudentController::class, 'show']);
        Route::post('/students', [StudentController::class, 'store'])->middleware('role:super_admin,school_admin,principal');
        Route::put('/students/{student}', [StudentController::class, 'update'])->middleware('role:super_admin,school_admin,principal');
        Route::post('/students/promote', [StudentController::class, 'promote'])->middleware('role:super_admin,school_admin,principal');

        Route::get('/teachers', [TeacherController::class, 'index']);
        Route::get('/class-assignments', [TeacherController::class, 'assignments']);

        // Phase 4: QR Student ID & Scanning
        Route::get('/students/{student}/qr-code', [QrCodeController::class, 'show']);
        Route::post('/students/{student}/qr-code/regenerate', [QrCodeController::class, 'regenerate'])
            ->middleware('role:super_admin,school_admin,principal');
        Route::post('/qr/scan', [QrCodeController::class, 'scan'])
            ->middleware('role:super_admin,school_admin,principal,teacher');
        Route::get('/qr/logs', [QrCodeController::class, 'logs']);

        // Phase 5: Attendance & Import
        Route::get('/attendance/students', [AttendanceController::class, 'index']);
        Route::get('/attendance/students/{student}/summary', [AttendanceController::class, 'summary']);
        Route::post('/attendance/students', [AttendanceController::class, 'store'])
            ->middleware('role:super_admin,school_admin,principal,teacher');
        Route::post('/attendance/import', [AttendanceController::class, 'import'])
            ->middleware('role:super_admin,school_admin,principal,teacher');

        // Phase 6: Leaves & Calendar
        Route::get('/leaves', [LeaveController::class, 'index']);
        Route::post('/leaves', [LeaveController::class, 'store']);
        Route::post('/leaves/{leave}/review', [LeaveController::class, 'review'])
            ->middleware('role:super_admin,school_admin,principal,teacher');

        Route::get('/calendar', [CalendarController::class, 'index']);
        Route::post('/calendar/holidays', [CalendarController::class, 'storeHoliday'])
            ->middleware('role:super_admin,school_admin,principal');
        Route::post('/calendar/events', [CalendarController::class, 'storeEvent'])
            ->middleware('role:super_admin,school_admin,principal');

        // Phase 7: Circulars & Acknowledgements
        Route::get('/circulars', [CircularController::class, 'index']);
        Route::post('/circulars', [CircularController::class, 'store'])
            ->middleware('role:super_admin,school_admin,principal');
        Route::post('/circulars/{circular}/acknowledge', [CircularController::class, 'acknowledge'])
            ->middleware('role:parent');
        Route::get('/circulars/{circular}/report', [CircularController::class, 'report'])
            ->middleware('role:super_admin,school_admin,principal');

        // Phase 8 & 9: Fees, Payments & Accounting
        Route::get('/fees/dues', [FeePaymentController::class, 'dues']);
        Route::post('/payments/order', [FeePaymentController::class, 'createOrder']);
        Route::post('/payments/verify', [FeePaymentController::class, 'verify']);

        Route::middleware('role:super_admin,school_admin')->prefix('accounting')->group(function () {
            Route::get('/accounts', [AccountingController::class, 'accounts']);
            Route::get('/summary', [AccountingController::class, 'summary']);
            Route::post('/expenses', [AccountingController::class, 'storeExpense']);
            Route::post('/journals', [AccountingController::class, 'storeJournal']);
        });

        // Phase 10: Exams & Analytics
        Route::get('/examinations', [ExamController::class, 'index']);
        Route::post('/marks', [ExamController::class, 'enterMarks'])
            ->middleware('role:super_admin,school_admin,principal,teacher');
        Route::post('/examinations/{examination}/publish', [ExamController::class, 'publish'])
            ->middleware('role:super_admin,school_admin,principal');
        Route::get('/analytics/student/{student}', [ExamController::class, 'analytics']);

        // Phase 11: Homework & Timetables
        Route::get('/homework', [HomeworkTimetableController::class, 'homeworkIndex']);
        Route::post('/homework', [HomeworkTimetableController::class, 'homeworkStore'])
            ->middleware('role:super_admin,school_admin,principal,teacher');
        Route::post('/homework/{homework}/submit', [HomeworkTimetableController::class, 'submitHomework'])
            ->middleware('role:student,parent');
        Route::get('/timetables', [HomeworkTimetableController::class, 'timetableIndex']);

        // Phase 12: Admissions & Certificates
        Route::get('/admissions', [AdmissionCertificateController::class, 'admissionIndex'])
            ->middleware('role:super_admin,school_admin,principal');
        Route::post('/admissions/{application}/review', [AdmissionCertificateController::class, 'reviewAdmission'])
            ->middleware('role:super_admin,school_admin,principal');
        Route::post('/certificates/issue', [AdmissionCertificateController::class, 'issueCertificate'])
            ->middleware('role:super_admin,school_admin,principal');

        // Phase 13: Notifications & Messaging
        Route::get('/notifications', [CommunicationController::class, 'notifications']);
        Route::post('/notifications/{notification}/read', [CommunicationController::class, 'markNotificationRead']);
        Route::get('/messages', [CommunicationController::class, 'messages']);
        Route::post('/messages', [CommunicationController::class, 'sendMessage']);

        // Phase 14: Transport & Library
        Route::get('/transport', [TransportLibraryController::class, 'transportIndex']);
        Route::get('/library/books', [TransportLibraryController::class, 'libraryBooks']);
        Route::post('/library/issue', [TransportLibraryController::class, 'issueBook'])
            ->middleware('role:super_admin,school_admin');
    });
});
