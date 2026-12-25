<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Http\Middleware\ApplyFilamentTheme;
use App\Http\Middleware\ResolveSchoolTenant;
use App\Services\ThemeService;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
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
                $sub = e($branding['sidebar_subtitle'] ?? 'SCHOOL MANAGEMENT. SIMPLIFIED.');
                $logoUrl = ! empty($branding['logo_path']) ? asset('storage/' . $branding['logo_path']) : null;

                $imgHtml = $logoUrl
                    ? '<img src="' . e($logoUrl) . '" alt="Logo" style="height:32px;width:32px;border-radius:8px;object-fit:cover;">'
                    : '';

                return new HtmlString(
                    '<div style="display:flex;align-items:center;gap:10px;line-height:1.15;">'
                    . $imgHtml
                    . '<div><div class="sms-brand-title" style="font-weight:700;font-size:15px;">' . $name . '</div>'
                    . '<div style="font-size:10px;letter-spacing:0.06em;text-transform:uppercase;color:#64748B;">' . $sub . '</div></div></div>'
                );
            })
            ->favicon(! empty($defaultBranding['favicon_path']) ? asset('storage/' . ltrim($defaultBranding['favicon_path'], '/')) . '?v=' . md5($defaultBranding['favicon_path']) : null)
            ->login()
            ->globalSearch(true)
            ->sidebarCollapsibleOnDesktop()
            ->defaultThemeMode($mode)
            ->darkMode(true)
            ->navigationGroups([
                NavigationGroup::make('Students & Staff')->collapsible(),
                NavigationGroup::make('Academics')->collapsible(),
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
                    $themeService = app(ThemeService::class);
                    $theme = $themeService->getThemeForSchool($schoolId);
                    $branding = $themeService->getBranding($schoolId);

                    return new HtmlString(view('filament.theme.admin-shell', [
                        'theme' => $theme,
                        'branding' => $branding,
                    ])->render());
                }
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): HtmlString => new HtmlString(<<<'HTML'
<div class="sms-sidebar-footer" style="padding:10px 14px;border-top:1px solid rgba(15, 30, 61, 0.08);">
    <button type="button" onclick="window.smsToggleMenuCustomizer()" title="Customize menu" style="display:flex;align-items:center;gap:10px;width:100%;padding:8px 10px;border-radius:9999px;font-size:13.5px;font-weight:500;color:#3C3C43;cursor:pointer;background:transparent;border:none;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#C9A25A" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" /></svg>
        <span>Customize menu</span>
    </button>
</div>
HTML)
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(
                    view('filament.theme.admin-scripts')->render()
                    . (\App\Filament\Pages\ThemeSettings::canAccess() ? \Illuminate\Support\Facades\Blade::render('@livewire(\'theme-drawer\')') : '')
                )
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
