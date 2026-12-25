<?php

namespace App\Providers\Filament;

use App\Http\Middleware\ApplyFilamentTheme;
use App\Http\Middleware\ResolveSchoolTenant;
use App\Services\ThemeService;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $themeService = app(ThemeService::class);
        $defaultTheme = $themeService->getThemeForSchool(null);
        $defaultBranding = $themeService->getBranding(null);
        $mode = match ($defaultTheme['default_theme_mode'] ?? 'light') {
            'dark' => ThemeMode::Dark,
            'system' => ThemeMode::System,
            default => ThemeMode::Light,
        };

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName($defaultBranding['brand_name'] ?? 'School Management System')
            ->brandLogo(function (): HtmlString {
                $schoolId = auth()->user()?->school_id;
                $branding = app(ThemeService::class)->getBranding($schoolId);
                $name = e($branding['brand_name'] ?? 'School Management System');
                $sub = e($branding['sidebar_subtitle'] ?? 'School Management');
                $logoUrl = ! empty($branding['logo_path']) ? asset('storage/' . $branding['logo_path']) : null;

                $imgHtml = $logoUrl
                    ? '<img src="' . e($logoUrl) . '" alt="Logo" style="height:32px;width:32px;border-radius:8px;object-fit:cover;">'
                    : '';

                return new HtmlString(
                    '<div style="display:flex;align-items:center;gap:10px;line-height:1.15;">'
                    . $imgHtml
                    . '<div><div style="font-weight:700;font-size:15px;color:#0F1E3D;">' . $name . '</div>'
                    . '<div style="font-size:10px;letter-spacing:0.06em;text-transform:uppercase;color:#64748B;">' . $sub . '</div></div></div>'
                );
            })
            ->favicon(! empty($defaultBranding['favicon_path']) ? asset('storage/' . $defaultBranding['favicon_path']) : null)
            ->login()
            ->sidebarCollapsibleOnDesktop()
            ->defaultThemeMode($mode)
            ->darkMode((bool) ($defaultTheme['dark_mode_enabled'] ?? true))
            ->navigationGroups([
                NavigationGroup::make('Academics')->collapsible(),
                NavigationGroup::make('Students & Staff')->collapsible(),
                NavigationGroup::make('Attendance & Tasks')->collapsible(),
                NavigationGroup::make('Calendar & Notices')->collapsible(),
                NavigationGroup::make('Fees & Accounting')->collapsible(),
                NavigationGroup::make('Exams & Library')->collapsible(),
                NavigationGroup::make('Admissions & Certificates')->collapsible(),
                NavigationGroup::make('Platform')->collapsible(),
                NavigationGroup::make('Settings')->collapsible(),
            ])
            ->colors([
                'primary' => Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                function (): HtmlString {
                    $schoolId = auth()->user()?->school_id;
                    $theme = app(ThemeService::class)->getThemeForSchool($schoolId);

                    $primary = e($theme['primary_color']);
                    $secondary = e($theme['secondary_color']);
                    $sidebarBg = e($theme['sidebar_bg_color']);
                    $sidebarText = e($theme['sidebar_text_color']);
                    $sidebarIcon = e($theme['sidebar_icon_color'] ?? '#C9A25A');
                    $sidebarActive = e($theme['sidebar_active_color'] ?? $primary);
                    $headerBg = e($theme['header_bg_color']);
                    $headerText = e($theme['header_text_color']);
                    $mode = e($theme['default_theme_mode'] ?? 'light');

                    $css = <<<HTML
<script>
    (function() {
        var mode = '{$mode}';
        if (mode === 'light') {
            localStorage.setItem('theme', 'light');
            document.documentElement.classList.remove('dark');
        } else if (mode === 'dark') {
            localStorage.setItem('theme', 'dark');
            document.documentElement.classList.add('dark');
        }
    })();
    document.addEventListener('DOMContentLoaded', function() {
        var mode = '{$mode}';
        if (mode === 'light') {
            document.documentElement.classList.remove('dark');
        } else if (mode === 'dark') {
            document.documentElement.classList.add('dark');
        }
    });
</script>
<style>
    :root {
        --jc-primary: {$primary};
        --jc-secondary: {$secondary};
        --jc-sidebar-bg: {$sidebarBg};
        --jc-sidebar-text: {$sidebarText};
        --jc-sidebar-icon: {$sidebarIcon};
        --jc-sidebar-active: {$sidebarActive};
        --jc-header-bg: {$headerBg};
        --jc-header-text: {$headerText};
    }
    html:not(.dark) body,
    html:not(.dark) .fi-layout,
    html:not(.dark) .fi-main-ctn {
        background-color: #F4F6FA !important;
        color: #0F1E3D !important;
    }
    /* Primary & Secondary Pill Buttons (Image 2 & 3) */
    .fi-btn.fi-color-primary,
    button[type="submit"].fi-btn {
        background-color: var(--jc-primary) !important;
        border-color: var(--jc-primary) !important;
        color: #ffffff !important;
        border-radius: 9999px !important;
        padding-left: 1.15rem !important;
        padding-right: 1.15rem !important;
    }
    .fi-btn.fi-color-gray,
    .fi-btn.fi-color-info {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: var(--jc-primary) !important;
        border-radius: 9999px !important;
    }
    /* Sidebar (Image 2) */
    .fi-sidebar {
        background-color: var(--jc-sidebar-bg) !important;
        color: var(--jc-sidebar-text) !important;
        border-right: 1px solid #E5E7EB !important;
    }
    .fi-sidebar .fi-sidebar-item-label,
    .fi-sidebar .fi-sidebar-group-label,
    .fi-sidebar button {
        color: var(--jc-sidebar-text) !important;
    }
    .fi-sidebar .fi-sidebar-item-icon {
        color: var(--jc-sidebar-icon) !important;
    }
    .fi-sidebar .fi-sidebar-item-btn:hover {
        background-color: rgba(0, 0, 0, 0.04) !important;
        border-radius: 9999px !important;
    }
    .fi-sidebar .fi-sidebar-item-active > a {
        background-color: var(--jc-sidebar-active) !important;
        color: #ffffff !important;
        border-radius: 9999px !important;
        box-shadow: 0 4px 10px rgba(15, 30, 61, 0.18);
    }
    .fi-sidebar .fi-sidebar-item-active > a .fi-sidebar-item-label,
    .fi-sidebar .fi-sidebar-item-active > a .fi-sidebar-item-icon {
        color: #ffffff !important;
    }
    /* Top Header */
    .fi-topbar,
    .fi-topbar > nav {
        background-color: var(--jc-header-bg) !important;
        color: var(--jc-header-text) !important;
        border-bottom: 1px solid #E5E7EB !important;
    }
    .fi-topbar * {
        color: var(--jc-header-text);
    }
    /* Table & Card Look (Image 3) */
    .fi-ta-ctn,
    .fi-section {
        background-color: #ffffff !important;
        border-radius: 16px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 2px 10px rgba(15, 30, 61, 0.04) !important;
    }
    .fi-ta-header-cell {
        background-color: #F8FAFC !important;
        color: #475569 !important;
        font-weight: 600 !important;
    }
    .fi-pagination-item-active > button {
        background-color: var(--jc-primary) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
    }
</style>
HTML;

                    return new HtmlString($css);
                }
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('sms-theme-updated', (event) => {
            const mode = event.mode || 'light';
            localStorage.setItem('theme', mode);
            localStorage.setItem('sms_theme_locked', '1');
            setTimeout(() => window.location.reload(), 500);
        });
    });
</script>
HTML)
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                ResolveSchoolTenant::class,
                ApplyFilamentTheme::class,
            ]);
    }
}
