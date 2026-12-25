<?php

namespace App\Providers\Filament;

use App\Http\Middleware\ApplyFilamentTheme;
use App\Http\Middleware\ResolveSchoolTenant;
use App\Services\ThemeService;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('School Management System')
            ->login()
            ->colors([
                'primary' => Color::Indigo,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                function (): HtmlString {
                    $schoolId = auth()->user()?->school_id;
                    $theme = app(ThemeService::class)->getThemeForSchool($schoolId);

                    return new HtmlString(sprintf(
                        '<style>:root{--jc-primary:%s;--jc-secondary:%s;--jc-accent:%s;--jc-sidebar-bg:%s;--jc-sidebar-text:%s;--jc-header-bg:%s;--jc-header-text:%s;}</style>',
                        e($theme['primary_color']),
                        e($theme['secondary_color']),
                        e($theme['accent_color']),
                        e($theme['sidebar_bg_color']),
                        e($theme['sidebar_text_color']),
                        e($theme['header_bg_color']),
                        e($theme['header_text_color']),
                    ));
                }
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
