# JuniChat – System Architecture

## 1. High-Level Architecture

JuniChat is a multi-tenant (multi-school) School ERP and Communication Platform built on **one centralized Laravel backend** and **one centralized MySQL database**, serving:
- **Web Application** (Laravel Filament Panels: Super Admin, School Admin, Principal, Teacher, Parent, Student + Public Online Admission & Certificate Verification)
- **Mobile Application** (React Native + Expo + TypeScript + Expo Router for Android & iOS)

```
+-------------------------------------------------------------------+
|                        CLIENTS                                    |
|  +---------------------------+   +-----------------------------+  |
|  | Web App (Laravel Filament |   | Mobile App (React Native    |  |
|  | + Blade / Livewire)       |   | Expo Android & iOS)         |  |
|  +-------------+-------------+   +--------------+--------------+  |
+----------------|--------------------------------|-----------------+
                 |                                |
                 |       HTTPS / REST JSON        |
                 |    (Laravel Sanctum Tokens)    |
                 v                                v
+-------------------------------------------------------------------+
|                   LARAVEL 11/12 BACKEND (Single Core)             |
|  - Tenant Resolution Middleware (school_id isolation)             |
|  - RBAC (Roles & Permissions)                                     |
|  - Domain Services (Fees, Attendance, QR, Accounting, Results)    |
|  - Dynamic Theme & Color Settings Engine                          |
|  - Queues, Scheduler, Events, Listeners, Notifications (FCM/Mail) |
+--------------------------------+----------------------------------+
                                 |
                                 v
+-------------------------------------------------------------------+
|                   CENTRALIZED MYSQL 8 DATABASE                    |
|               Database: school_management_system                  |
+-------------------------------------------------------------------+
```

## 2. Multi-School Tenant Isolation

Every school-owned table contains `school_id` (indexed foreign key to `schools.id`).
- **Super Admin** operates across all schools (`school_id = null` or scoped via switcher).
- **School Users** (School Admin, Principal, Teacher, Parent, Student) are bound to their `school_id`.
- **Tenant Isolation**:
  - `BelongsToSchool` trait on models with a global scope (`SchoolScope`) when a tenant context is active.
  - `ResolveSchoolTenant` middleware resolves and enforces `school_id` on API and Web requests, preventing cross-school data access (403 Forbidden on mismatch).
  - Active `academic_year_id` context per school.

## 3. Dynamic Color Code & Theme Settings Architecture

As requested, the entire platform's color palette and branding can be managed from the **Settings Module** (`school_settings` / `theme_settings`):
- **Global Platform Defaults** (managed by Super Admin in `system_settings`).
- **Per-School Color Overrides** (managed by School Admin in `school_settings`):
  - `primary_color` (e.g. `#4F46E5`)
  - `secondary_color` (e.g. `#0EA5E9`)
  - `accent_color` (e.g. `#10B981`)
  - `danger_color` (e.g. `#EF4444`)
  - `warning_color` (e.g. `#F59E0B`)
  - `info_color` (e.g. `#3B82F6`)
  - `success_color` (e.g. `#22C55E`)
  - `sidebar_bg_color`, `sidebar_text_color`
  - `header_bg_color`, `header_text_color`
  - `dark_mode_enabled`, `default_theme_mode` (`light` | `dark` | `system`)
- **Consumption**:
  - **Filament Panels**: Dynamically inject CSS variables (`--jc-primary`, `--jc-secondary`, etc.) and Filament `Color` palettes per tenant/system setting.
  - **Mobile App (React Native)**: Fetches `/api/v1/theme` (or `/api/v1/bootstrap`) on startup/login and applies the exact color tokens across all screens.

## 4. Security Architecture

- **Authentication**: Laravel Sanctum (stateless API tokens for mobile with device name + FCM token binding; session auth for Filament web panels).
- **Authorization**: Spatie-style / database-backed `roles` and `permissions` scoped by user role (`super_admin`, `school_admin`, `principal`, `teacher`, `parent`, `student`).
- **Parent-Child & Teacher-Class Scoping**:
  - Parents can only access students linked in `parent_student`.
  - Teachers can only access divisions/subjects assigned in `class_assignments`.
  - Students can only access their own records.
- **QR Code Security**: Non-guessable HMAC/UUID signed tokens in `student_qr_codes`; no PII embedded in raw QR payload.
- **Private Storage**: Documents (admissions, certificates, homework, receipts) stored on private disk, served via signed temporary URLs.
- **Audit Logging**: `audit_logs` records sensitive mutations (marks, fees, certificates, attendance corrections, settings).
