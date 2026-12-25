<?php

namespace App\Services;

use App\Models\SchoolSetting;
use App\Models\SystemSetting;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ThemeService
{
    public const COLOR_KEYS = [
        'primary_color',
        'secondary_color',
        'accent_color',
        'danger_color',
        'warning_color',
        'info_color',
        'success_color',
        'sidebar_bg_color',
        'sidebar_text_color',
        'header_bg_color',
        'header_text_color',
        'default_theme_mode',
        'dark_mode_enabled',
    ];

    public const DEFAULT_THEME = [
        'primary_color' => '#4F46E5',
        'secondary_color' => '#0EA5E9',
        'accent_color' => '#10B981',
        'danger_color' => '#EF4444',
        'warning_color' => '#F59E0B',
        'info_color' => '#3B82F6',
        'success_color' => '#22C55E',
        'sidebar_bg_color' => '#1E1B4B',
        'sidebar_text_color' => '#FFFFFF',
        'header_bg_color' => '#FFFFFF',
        'header_text_color' => '#0F172A',
        'default_theme_mode' => 'light',
        'dark_mode_enabled' => '1',
    ];

    public function getThemeForSchool(?int $schoolId = null): array
    {
        $cacheKey = 'junichat_theme_' . ($schoolId ?? 'global');

        return Cache::remember($cacheKey, 300, function () use ($schoolId) {
            $theme = self::DEFAULT_THEME;

            if (Schema::hasTable('system_settings')) {
                $system = SystemSetting::query()
                    ->where('group', 'theme')
                    ->pluck('value', 'key')
                    ->toArray();

                foreach ($system as $key => $value) {
                    if ($value !== null && $value !== '') {
                        $theme[$key] = $value;
                    }
                }
            }

            if ($schoolId !== null && Schema::hasTable('school_settings')) {
                $school = SchoolSetting::withoutGlobalScopes()
                    ->where('school_id', $schoolId)
                    ->where('group', 'theme')
                    ->pluck('value', 'key')
                    ->toArray();

                foreach ($school as $key => $value) {
                    if ($value !== null && $value !== '') {
                        $theme[$key] = $value;
                    }
                }
            }

            $theme['dark_mode_enabled'] = filter_var($theme['dark_mode_enabled'], FILTER_VALIDATE_BOOLEAN);

            return $theme;
        });
    }

    public function updateSystemTheme(array $attributes): array
    {
        foreach ($attributes as $key => $value) {
            if (! in_array($key, self::COLOR_KEYS, true)) {
                continue;
            }

            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
                    'group' => 'theme',
                ]
            );
        }

        Cache::forget('junichat_theme_global');

        return $this->getThemeForSchool(null);
    }

    public function updateSchoolTheme(int $schoolId, array $attributes): array
    {
        foreach ($attributes as $key => $value) {
            if (! in_array($key, self::COLOR_KEYS, true)) {
                continue;
            }

            SchoolSetting::withoutGlobalScopes()->updateOrCreate(
                ['school_id' => $schoolId, 'key' => $key],
                [
                    'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
                    'group' => 'theme',
                ]
            );
        }

        Cache::forget('junichat_theme_' . $schoolId);

        return $this->getThemeForSchool($schoolId);
    }

    public function toFilamentColors(?int $schoolId = null): array
    {
        $theme = $this->getThemeForSchool($schoolId);

        return [
            'primary' => Color::hex($theme['primary_color']),
            'danger' => Color::hex($theme['danger_color']),
            'warning' => Color::hex($theme['warning_color']),
            'info' => Color::hex($theme['info_color']),
            'success' => Color::hex($theme['success_color']),
        ];
    }
}
