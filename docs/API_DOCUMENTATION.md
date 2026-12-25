# JuniChat – REST API Documentation (`/api/v1`)

All endpoints return JSON. Protected endpoints require `Authorization: Bearer <token>` (Laravel Sanctum).

## Phase 1: Auth, Bootstrap & Dynamic Theme Settings
- `GET  /api/v1/health` – System & DB health check
- `GET  /api/v1/theme` – Fetch dynamic color palette & branding (global or `?school_code=...`)
- `POST /api/v1/auth/login` – Login with email/phone + password + optional `school_code` & `device_name`
- `POST /api/v1/auth/logout` – Revoke current Sanctum token
- `GET  /api/v1/auth/me` – Authenticated user profile, role, school, active academic year, and theme colors
- `PUT  /api/v1/auth/fcm-token` – Register/update Firebase Cloud Messaging token

## Phase 2: Super Admin, School Settings & Academics
- `GET/POST/PUT /api/v1/schools` – School management (Super Admin)
- `GET/PUT      /api/v1/school/settings` – School settings & dynamic color codes (School Admin)
- `GET/POST/PUT /api/v1/academic-years` – Academic year management
- `GET/POST/PUT /api/v1/standards` – Standards (Nursery to 12)
- `GET/POST/PUT /api/v1/divisions` – Divisions & class teacher assignment
- `GET/POST/PUT /api/v1/subjects` – Subject management

## Phase 3: Students, Parents, Teachers & Staff
- `GET/POST/PUT /api/v1/students` – Student admission, profile, promotion, transfer
- `GET/POST/PUT /api/v1/parents` – Parent profiles & child linking
- `GET/POST/PUT /api/v1/teachers` – Teacher & staff management

## Phase 4: QR Student ID & Scanning
- `GET  /api/v1/students/{id}/qr-code` – Get/generate student QR token & ID card PDF
- `POST /api/v1/students/{id}/qr-code/regenerate` – Revoke old & issue new QR token
- `POST /api/v1/qr/scan` – Teacher/staff scan entry/exit with duplicate-scan protection
- `GET  /api/v1/qr/logs` – QR scan history

## Phase 5 & 6: Attendance, Leave & Calendar
- `GET/POST /api/v1/attendance/students` – Daily & class-wise attendance + late detection
- `POST     /api/v1/attendance/import` – Excel attendance preview & queued import
- `GET/POST /api/v1/leaves` – Leave applications & approval/rejection/escalation
- `GET/POST /api/v1/calendar` – Holidays & school calendar events

## Phase 7: Circulars & Parent Acknowledgements
- `GET/POST /api/v1/circulars` – Publish & view circulars
- `POST     /api/v1/circulars/{id}/acknowledge` – Parent "Read & Acknowledge"
- `GET      /api/v1/circulars/{id}/report` – Acknowledgement analytics

## Phase 8 & 9: Fees, Payments & Accounting
- `GET      /api/v1/fees/dues` – Student/parent pending & paid fees
- `POST     /api/v1/payments/order` – Create Razorpay/gateway order
- `POST     /api/v1/payments/verify` – Verify payment & generate PDF receipt
- `POST     /api/v1/webhooks/payment` – Payment gateway webhook
- `GET/POST /api/v1/accounting/*` – Chart of accounts, vouchers, income/expense, ledger

## Phase 10 & 11: Exams, Analytics, Homework & Timetable
- `GET/POST /api/v1/examinations` – Exams, marks entry, results, PDF report cards
- `GET      /api/v1/analytics/student/{id}` – Real-time student performance analytics
- `GET/POST /api/v1/homework` – Homework creation & student assignment submissions
- `GET/POST /api/v1/timetables` – Division & teacher timetables

## Phase 12–14: Admissions, Certificates, Messaging, Transport & Library
- `GET/POST /api/v1/admissions` – Online admission portal & admin review
- `GET/POST /api/v1/certificates` – Digital certificate generation & public verification
- `GET/POST /api/v1/messages` – Parent-teacher messaging
- `GET/POST /api/v1/notifications` – In-app notifications & preferences
- `GET/POST /api/v1/transport/*` & `/api/v1/library/*` – Transport & Library APIs
