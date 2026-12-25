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
        $modeStr = $defaultTheme['default_theme_mode'] ?? 'light';
        $mode = match ($modeStr) {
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
            ->darkMode($modeStr !== 'light')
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
        function syncMode() {
            if (mode === 'light') {
                localStorage.setItem('theme', 'light');
                document.documentElement.classList.remove('dark');
            } else if (mode === 'dark') {
                localStorage.setItem('theme', 'dark');
                document.documentElement.classList.add('dark');
            }
        }
        syncMode();
        document.addEventListener('DOMContentLoaded', syncMode);
        document.addEventListener('livewire:navigated', syncMode);
        if (mode === 'light') {
            new MutationObserver(function() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                }
            }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        }
    })();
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
    html, body, .fi-body, .fi-layout, .fi-main, .fi-main-ctn {
        background: #F3F5F9 !important;
        color: #0F1E3D !important;
    }
    .fi-header-heading, .fi-breadcrumbs-item-label, .fi-section-header-heading {
        color: #0F1E3D !important;
    }
    /* Primary & Secondary Pill Buttons */
    .fi-btn.fi-color-primary,
    button[type="submit"].fi-btn {
        background-color: var(--jc-primary) !important;
        border-color: var(--jc-primary) !important;
        color: #ffffff !important;
        border-radius: 9999px !important;
        padding-left: 1.2rem !important;
        padding-right: 1.2rem !important;
        font-weight: 600 !important;
    }
    .fi-btn.fi-color-gray,
    .fi-btn.fi-color-info {
        background-color: #ffffff !important;
        border: 1px solid #E2E8F0 !important;
        color: var(--jc-primary) !important;
        border-radius: 10px !important;
    }
    /* Sidebar */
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
    .fi-sidebar .fi-sidebar-item-active > a,
    .fi-sidebar .fi-sidebar-item.fi-active > a,
    .fi-sidebar a[aria-current="page"] {
        background-color: var(--jc-sidebar-active) !important;
        color: #ffffff !important;
        border-radius: 9999px !important;
        box-shadow: 0 4px 12px rgba(15, 30, 61, 0.18);
    }
    .fi-sidebar .fi-sidebar-item-active > a *,
    .fi-sidebar .fi-sidebar-item.fi-active > a *,
    .fi-sidebar a[aria-current="page"] * {
        color: #ffffff !important;
    }
    /* Top Header */
    .fi-topbar,
    .fi-topbar > nav {
        background-color: var(--jc-header-bg) !important;
        color: var(--jc-header-text) !important;
        border-bottom: 1px solid #E5E7EB !important;
    }
    /* Omneo / PTA Table Card Look */
    .fi-ta-ctn,
    .fi-section {
        background-color: #ffffff !important;
        border-radius: 16px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 4px 18px rgba(15, 30, 61, 0.04) !important;
    }
    .fi-ta-header-toolbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 14px 18px !important;
        border-bottom: 1px solid #F1F5F9 !important;
    }
    .fi-ta-search-field {
        order: -1 !important;
        margin-right: auto !important;
        min-width: 260px;
    }
    .fi-ta-search-field .fi-input-wrp {
        border-radius: 10px !important;
        border: 1px solid #E2E8F0 !important;
        background: #FFFFFF !important;
    }
    .fi-ta-search-field svg {
        color: var(--jc-secondary) !important;
    }
    .fi-ta-header-cell {
        background-color: #F9FAFB !important;
        color: #475569 !important;
        font-weight: 600 !important;
        font-size: 12px !important;
    }
    .fi-ta-cell, .fi-ta-text-item-label {
        color: #1E293B !important;
    }
    /* Circular Edit & Delete Row Actions */
    .fi-ta-actions .fi-link,
    .fi-ta-actions .fi-icon-btn {
        border-radius: 9999px !important;
        padding: 6px 12px !important;
        background-color: #E0F2FE !important;
        color: #0284C7 !important;
    }
    .fi-ta-actions .fi-color-danger {
        background-color: #FEF3C7 !important;
        color: #D97706 !important;
    }
    /* Pagination (Image 2) */
    .fi-pagination {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 12px 18px !important;
        border-top: 1px solid #F1F5F9 !important;
    }
    .fi-pagination-item > button {
        border-radius: 8px !important;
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
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): HtmlString => new HtmlString(<<<'HTML'
<div style="padding:10px 14px;border-top:1px solid #E5E7EB;">
    <button type="button" onclick="window.smsToggleMenuCustomizer()" style="display:flex;align-items:center;gap:10px;width:100%;padding:8px 10px;border-radius:10px;font-size:13px;font-weight:500;color:#3C3C43;cursor:pointer;background:transparent;border:none;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#C9A25A" style="width:18px;height:18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" /></svg>
        <span>Customize menu</span>
    </button>
</div>
HTML)
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
<div id="sms-menu-customizer-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,30,61,0.45);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;padding:20px;width:360px;max-width:92vw;box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <strong style="font-size:15px;color:#0F1E3D;">Customize Sidebar Menu</strong>
            <button type="button" onclick="window.smsToggleMenuCustomizer()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#64748B;">×</button>
        </div>
        <div id="sms-menu-customizer-list" style="max-height:320px;overflow:auto;display:flex;flex-direction:column;gap:8px;margin-bottom:14px;"></div>
        <div style="display:flex;justify-content:space-between;gap:8px;">
            <button type="button" onclick="window.smsResetMenu()" style="padding:7px 14px;border-radius:9999px;border:1px solid #cbd5e1;background:#fff;font-size:12px;cursor:pointer;">Reset</button>
            <button type="button" onclick="window.smsToggleMenuCustomizer()" style="padding:7px 18px;border-radius:9999px;border:none;background:#0F1E3D;color:#fff;font-size:12px;font-weight:600;cursor:pointer;">Done</button>
        </div>
    </div>
</div>
<script>
    window.smsApplyMenuPrefs = function() {
        const hidden = JSON.parse(localStorage.getItem('sms_hidden_menu_groups') || '[]');
        document.querySelectorAll('.fi-sidebar-group').forEach(group => {
            const label = group.querySelector('.fi-sidebar-group-label')?.textContent?.trim();
            if (label) {
                group.style.display = hidden.includes(label) ? 'none' : '';
            }
        });
    };
    window.smsToggleMenuCustomizer = function() {
        const modal = document.getElementById('sms-menu-customizer-modal');
        if (modal.style.display === 'flex') {
            modal.style.display = 'none';
            return;
        }
        const list = document.getElementById('sms-menu-customizer-list');
        const hidden = JSON.parse(localStorage.getItem('sms_hidden_menu_groups') || '[]');
        list.innerHTML = '';
        document.querySelectorAll('.fi-sidebar-group').forEach(group => {
            const label = group.querySelector('.fi-sidebar-group-label')?.textContent?.trim();
            if (!label) return;
            const row = document.createElement('label');
            row.style.cssText = 'display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border:1px solid #e2e8f0;border-radius:10px;font-size:13px;cursor:pointer;';
            const checked = !hidden.includes(label) ? 'checked' : '';
            row.innerHTML = '<span>' + label + '</span><input type="checkbox" ' + checked + ' />';
            row.querySelector('input').addEventListener('change', (e) => {
                let cur = JSON.parse(localStorage.getItem('sms_hidden_menu_groups') || '[]');
                if (e.target.checked) cur = cur.filter(x => x !== label);
                else if (!cur.includes(label)) cur.push(label);
                localStorage.setItem('sms_hidden_menu_groups', JSON.stringify(cur));
                window.smsApplyMenuPrefs();
            });
            list.appendChild(row);
        });
        modal.style.display = 'flex';
    };
    window.smsResetMenu = function() {
        localStorage.removeItem('sms_hidden_menu_groups');
        window.smsApplyMenuPrefs();
        window.smsToggleMenuCustomizer();
    };
    document.addEventListener('DOMContentLoaded', window.smsApplyMenuPrefs);
    document.addEventListener('livewire:navigated', window.smsApplyMenuPrefs);
    document.addEventListener('livewire:init', () => {
        Livewire.on('sms-theme-updated', (event) => {
            const mode = event.mode || 'light';
            localStorage.setItem('theme', mode);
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
