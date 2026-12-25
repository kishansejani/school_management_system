<?php

namespace App\Http\Middleware;

use App\Services\ThemeService;
use Closure;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyFilamentTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $schoolId = $request->user()?->school_id;
        $colors = app(ThemeService::class)->toFilamentColors($schoolId);

        FilamentColor::register($colors);

        return $next($request);
    }
}
