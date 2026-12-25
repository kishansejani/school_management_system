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

    public const RAZORPAY_KEYS = [
        'razorpay_mode',
        'razorpay_key_id',
        'razorpay_key_secret',
        'razorpay_webhook_secret',
    ];

    public const DEFAULT_THEME = [
        'primary_color' => '#0F172A',
        'secondary_color' => '#D97706',
        'accent_color' => '#10B981',
        'danger_color' => '#EF4444',
        'warning_color' => '#F59E0B',
        'info_color' => '#3B82F6',
        'success_color' => '#22C55E',
        'sidebar_bg_color' => '#FFFFFF',
        'sidebar_text_color' => '#334155',
        'header_bg_color' => '#FFFFFF',
        'header_text_color' => '#0F172A',
        'default_theme_mode' => 'light',
        'dark_mode_enabled' => '1',
    ];

    public function getThemeForSchool(?int $schoolId = null): array
    {
        $cacheKey = 'sms_theme_' . ($schoolId ?? 'global');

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

        Cache::forget('sms_theme_global');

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

        Cache::forget('sms_theme_' . $schoolId);

        return $this->getThemeForSchool($schoolId);
    }

    public function getRazorpayConfig(?int $schoolId = null): array
    {
        $config = [
            'razorpay_mode' => 'test',
            'razorpay_key_id' => env('RAZORPAY_KEY_ID', ''),
            'razorpay_key_secret' => env('RAZORPAY_KEY_SECRET', ''),
            'razorpay_webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
        ];

        if (Schema::hasTable('system_settings')) {
            $sys = SystemSetting::where('group', 'payment')->pluck('value', 'key')->toArray();
            foreach ($sys as $k => $v) {
                if ($v !== null && $v !== '') {
                    $config[$k] = $v;
                }
            }
        }

        if ($schoolId !== null && Schema::hasTable('school_settings')) {
            $sch = SchoolSetting::withoutGlobalScopes()
                ->where('school_id', $schoolId)
                ->where('group', 'payment')
                ->pluck('value', 'key')
                ->toArray();
            foreach ($sch as $k => $v) {
                if ($v !== null && $v !== '') {
                    $config[$k] = $v;
                }
            }
        }

        return $config;
    }

    public function updateRazorpayConfig(?int $schoolId, array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            if (! in_array($key, self::RAZORPAY_KEYS, true)) {
                continue;
            }

            if ($schoolId === null) {
                SystemSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) ($value ?? ''), 'group' => 'payment']
                );
            } else {
                SchoolSetting::withoutGlobalScopes()->updateOrCreate(
                    ['school_id' => $schoolId, 'key' => $key],
                    ['value' => (string) ($value ?? ''), 'group' => 'payment']
                );
            }
        }
    }

    public function toFilamentColors(?int $schoolId = null): array
    {
        $theme = $this->getThemeForSchool($schoolId);

        return [
            'primary' => Color::hex($theme['primary_color']),
            'info' => Color::hex($theme['secondary_color']),
            'danger' => Color::hex($theme['danger_color']),
            'warning' => Color::hex($theme['warning_color']),
            'success' => Color::hex($theme['success_color']),
        ];
    }
}
