<?php

namespace App\Services;

use App\Models\School;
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
        'process_btn_bg',
        'process_btn_hover_bg',
        'cancel_btn_bg',
        'cancel_btn_hover_bg',
        'cancel_btn_text',
        'dropdown_active_text',
        'dropdown_active_bg',
        'subtab_active_bg',
        'subtab_active_text',
        'danger_color',
        'warning_color',
        'info_color',
        'success_color',
        'sidebar_bg_color',
        'sidebar_text_color',
        'sidebar_icon_color',
        'sidebar_active_color',
        'sidebar_hover_color',
        'header_bg_color',
        'header_text_color',
        'icon_color',
        'icon_color_view',
        'icon_color_edit',
        'icon_color_delete',
        'icon_color_toggle',
        'icon_color_print',
        'shadow_color',
        'active_preset',
        'default_theme_mode',
        'dark_mode_enabled',
    ];

    public const BRANDING_KEYS = [
        'brand_name',
        'sidebar_subtitle',
        'logo_path',
        'favicon_path',
    ];

    public const RAZORPAY_KEYS = [
        'razorpay_mode',
        'razorpay_key_id',
        'razorpay_key_secret',
        'razorpay_webhook_secret',
    ];

    // Exact default palette from Image 3 (School Navy)
    public const DEFAULT_THEME = [
        'primary_color' => '#0F1E3D',
        'secondary_color' => '#C9A25A',
        'accent_color' => '#C9A25A',
        'process_btn_bg' => '#0F1E3D',
        'process_btn_hover_bg' => '#0A1429',
        'cancel_btn_bg' => 'rgba(255, 255, 255, 0.35)',
        'cancel_btn_hover_bg' => 'rgba(255, 255, 255, 0.55)',
        'cancel_btn_text' => '#0F1E3D',
        'dropdown_active_text' => '#0F1E3D',
        'dropdown_active_bg' => 'rgba(15, 30, 61, 0.08)',
        'subtab_active_bg' => '#0F1E3D',
        'subtab_active_text' => '#ffffff',
        'danger_color' => '#EF4444',
        'warning_color' => '#F59E0B',
        'info_color' => '#3B82F6',
        'success_color' => '#22C55E',
        'sidebar_bg_color' => 'rgba(255, 255, 255, 0.35)',
        'sidebar_text_color' => '#3c3c43',
        'sidebar_icon_color' => '#C9A25A',
        'sidebar_active_color' => '#0F1E3D',
        'sidebar_hover_color' => 'rgba(0, 0, 0, 0.04)',
        'header_bg_color' => 'rgba(255, 255, 255, 0.35)',
        'header_text_color' => '#0F1E3D',
        'icon_color' => '#C9A25A',
        'icon_color_view' => '#C9A25A',
        'icon_color_edit' => '#C9A25A',
        'icon_color_delete' => '#C9A25A',
        'icon_color_toggle' => '#C9A25A',
        'icon_color_print' => '#C9A25A',
        'shadow_color' => '#0F1E3D',
        'active_preset' => 'School Navy',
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

    public function resetThemeDefaults(?int $schoolId = null): array
    {
        if ($schoolId === null) {
            return $this->updateSystemTheme(self::DEFAULT_THEME);
        }

        SchoolSetting::withoutGlobalScopes()
            ->where('school_id', $schoolId)
            ->where('group', 'theme')
            ->delete();

        Cache::forget('sms_theme_' . $schoolId);

        return $this->getThemeForSchool($schoolId);
    }

    public function applyThemeToEveryone(array $attributes): array
    {
        $updated = $this->updateSystemTheme($attributes);

        if (Schema::hasTable('school_settings')) {
            SchoolSetting::withoutGlobalScopes()
                ->where('group', 'theme')
                ->delete();
        }

        if (Schema::hasTable('schools')) {
            foreach (School::pluck('id') as $sid) {
                Cache::forget('sms_theme_' . $sid);
            }
        }

        return $updated;
    }

    public function getBranding(?int $schoolId = null): array
    {
        $branding = [
            'brand_name' => 'School Management System',
            'sidebar_subtitle' => 'School Management',
            'logo_path' => null,
            'favicon_path' => null,
        ];

        if ($schoolId !== null && Schema::hasTable('schools')) {
            $school = School::find($schoolId);
            if ($school) {
                $branding['brand_name'] = $school->name;
                $branding['logo_path'] = $school->logo_path;
            }
        }

        if (Schema::hasTable('system_settings')) {
            $sys = SystemSetting::where('group', 'branding')->pluck('value', 'key')->toArray();
            foreach ($sys as $k => $v) {
                if ($v !== null && $v !== '') {
                    $branding[$k] = $v;
                }
            }
        }

        if ($schoolId !== null && Schema::hasTable('school_settings')) {
            $sch = SchoolSetting::withoutGlobalScopes()
                ->where('school_id', $schoolId)
                ->where('group', 'branding')
                ->pluck('value', 'key')
                ->toArray();
            foreach ($sch as $k => $v) {
                if ($v !== null && $v !== '') {
                    $branding[$k] = $v;
                }
            }
        }

        return $branding;
    }

    public function updateBranding(?int $schoolId, array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            if (! in_array($key, self::BRANDING_KEYS, true)) {
                continue;
            }

            if ($schoolId === null) {
                SystemSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) ($value ?? ''), 'group' => 'branding']
                );
            } else {
                SchoolSetting::withoutGlobalScopes()->updateOrCreate(
                    ['school_id' => $schoolId, 'key' => $key],
                    ['value' => (string) ($value ?? ''), 'group' => 'branding']
                );
            }
        }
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
