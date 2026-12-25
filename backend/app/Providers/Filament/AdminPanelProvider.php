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
        $defaultTheme = app(ThemeService::class)->getThemeForSchool(null);
        $mode = match ($defaultTheme['default_theme_mode'] ?? 'light') {
            'dark' => ThemeMode::Dark,
            'system' => ThemeMode::System,
            default => ThemeMode::Light,
        };

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('School Management System')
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
                    $headerBg = e($theme['header_bg_color']);
                    $headerText = e($theme['header_text_color']);
                    $mode = e($theme['default_theme_mode'] ?? 'light');

                    $css = <<<HTML
<script>
    (function() {
        var mode = '{$mode}';
        if (!localStorage.getItem('theme')) {
            localStorage.setItem('theme', mode);
        }
    })();
</script>
<style>
    :root {
        --jc-primary: {$primary};
        --jc-secondary: {$secondary};
        --jc-sidebar-bg: {$sidebarBg};
        --jc-sidebar-text: {$sidebarText};
        --jc-header-bg: {$headerBg};
        --jc-header-text: {$headerText};
    }
    .fi-btn.fi-color-primary,
    button[type="submit"].fi-btn {
        background-color: var(--jc-primary) !important;
        border-color: var(--jc-primary) !important;
        color: #ffffff !important;
        border-radius: 0.6rem !important;
    }
    .fi-btn.fi-color-gray,
    .fi-btn.fi-color-info {
        background-color: var(--jc-secondary) !important;
        border-color: var(--jc-secondary) !important;
        color: #ffffff !important;
        border-radius: 0.6rem !important;
    }
    .fi-sidebar {
        background-color: var(--jc-sidebar-bg) !important;
        color: var(--jc-sidebar-text) !important;
        border-right: 1px solid #e2e8f0;
    }
    .fi-sidebar .fi-sidebar-item-label,
    .fi-sidebar .fi-sidebar-group-label,
    .fi-sidebar .fi-sidebar-item-icon,
    .fi-sidebar-header .fi-logo,
    .fi-sidebar button {
        color: var(--jc-sidebar-text) !important;
    }
    .fi-sidebar .fi-sidebar-item-active > a {
        background-color: var(--jc-primary) !important;
        color: #ffffff !important;
        border-radius: 9999px !important;
    }
    .fi-sidebar .fi-sidebar-item-active > a .fi-sidebar-item-label,
    .fi-sidebar .fi-sidebar-item-active > a .fi-sidebar-item-icon {
        color: #ffffff !important;
    }
    .fi-topbar > nav {
        background-color: var(--jc-header-bg) !important;
        color: var(--jc-header-text) !important;
        border-bottom: 1px solid #e2e8f0;
    }
    .fi-topbar > nav * {
        color: var(--jc-header-text);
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
            setTimeout(() => window.location.reload(), 600);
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
