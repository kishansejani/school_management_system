<?php

namespace App\Http\Middleware;

use App\Services\ThemeService;
use Closure;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyFilamentTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $schoolId = $request->user()?->school_id;
        $service = app(ThemeService::class);

        FilamentColor::register($service->toFilamentColors($schoolId));

        $branding = $service->getBranding($schoolId);
        if (! empty($branding['favicon_path'])) {
            $faviconUrl = asset('storage/' . ltrim($branding['favicon_path'], '/')) . '?v=' . md5($branding['favicon_path']);
            Filament::getCurrentOrDefaultPanel()?->favicon($faviconUrl);
        }

        return $next($request);
    }
}
