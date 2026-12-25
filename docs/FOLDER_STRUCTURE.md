# JuniChat – Folder Structure

## Repository Root (`school_management_system/`)
```
school_management_system/
├── backend/                  # Laravel 11/12 + Filament Web + REST API
├── mobile/                   # React Native + Expo + TypeScript + Expo Router
├── docs/                     # Architecture, ER Diagram, API & Setup Docs
└── README.md
```

## Laravel Backend (`backend/`)
```
backend/
├── app/
│   ├── Console/Commands/
│   ├── Enums/                # UserRole, AttendanceStatus, LeaveStatus, etc.
│   ├── Events/
│   ├── Filament/
│   │   ├── SuperAdmin/       # Super Admin Panel (Schools, Subscriptions, Global Theme)
│   │   ├── Admin/            # School Admin Panel (Full ERP + Theme Settings)
│   │   ├── Principal/        # Principal Portal
│   │   ├── Teacher/          # Teacher Portal
│   │   ├── Parent/           # Parent Portal
│   │   └── Student/          # Student Portal
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   ├── Middleware/       # ResolveSchoolTenant, EnsureRole, ForceJson
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Imports/              # Maatwebsite Excel Imports
│   ├── Exports/              # Maatwebsite Excel Exports
│   ├── Jobs/
│   ├── Listeners/
│   ├── Models/
│   │   └── Concerns/         # BelongsToSchool, Auditable
│   ├── Notifications/        # FCM, Mail, Database, SMS
│   ├── Policies/
│   ├── Providers/
│   │   └── Filament/         # Panel providers with dynamic theme colors
│   └── Services/             # ThemeService, QrCodeService, AccountingService, etc.
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php               # /api/v1/* endpoints
│   └── web.php               # Public admission, certificate verification
└── tests/
    ├── Feature/
    └── Unit/
```

## React Native Mobile App (`mobile/`)
```
mobile/
├── app/                      # Expo Router file-based navigation
│   ├── (auth)/               # Login, Forgot Password, School Selection
│   ├── (parent)/             # Parent Tabs & Screens
│   ├── (teacher)/            # Teacher Tabs & Screens (incl. QR Scanner)
│   └── (student)/            # Student Tabs & Screens (incl. QR ID)
├── src/
│   ├── api/                  # Axios client, interceptors, endpoints
│   ├── components/           # Reusable themed UI components
│   ├── context/              # AuthContext, ThemeContext (dynamic colors from API)
│   ├── hooks/
│   ├── services/             # SecureStore, FCM Notifications, Offline/Error handling
│   └── types/                # TypeScript interfaces
├── app.json
└── package.json
```
