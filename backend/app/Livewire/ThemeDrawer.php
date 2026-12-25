<?php

namespace App\Livewire;

use App\Enums\UserRole;
use App\Services\ThemeService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ThemeDrawer extends Component
{
    public bool $open = false;

    public array $theme = [];

    public string $selectedPreset = 'School Navy';

    public function mount(): void
    {
        $schoolId = Auth::user()?->school_id;
        $service = app(ThemeService::class);
        $this->theme = $service->getThemeForSchool($schoolId);
        $this->selectedPreset = $this->theme['active_preset'] ?? 'School Navy';
    }

    public function toggleDrawer(): void
    {
        $this->open = ! $this->open;
    }

    public function setThemeColor(string $key, string $value): void
    {
        if (! in_array($key, ThemeService::COLOR_KEYS, true)) {
            return;
        }

        $this->theme[$key] = $value;
        if ($key === 'primary_color') {
            $this->theme['process_btn_bg'] = $value;
            $this->theme['subtab_active_bg'] = $value;
            $this->theme['sidebar_active_color'] = $value;
            $this->theme['dropdown_active_text'] = $value;
            $this->theme['cancel_btn_text'] = $value;
            $this->theme['shadow_color'] = $value;
        }
        if ($key === 'accent_color') {
            $this->theme['secondary_color'] = $value;
        }
    }

    public function applyPreset(string $preset): void
    {
        $presets = $this->getPresets();
        if (! isset($presets[$preset])) {
            return;
        }

        $this->selectedPreset = $preset;
        $this->theme = array_merge($this->theme, $presets[$preset], ['active_preset' => $preset]);
        $this->saveTheme();
    }

    public function saveTheme(): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $themeService = app(ThemeService::class);
        $schoolId = ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) ? null : $user->school_id;

        $payload = array_merge($this->theme, [
            'active_preset' => $this->selectedPreset,
            'secondary_color' => $this->theme['accent_color'] ?? $this->theme['secondary_color'] ?? '#C9A25A',
        ]);

        $this->theme = $schoolId === null
            ? $themeService->updateSystemTheme($payload)
            : $themeService->updateSchoolTheme($schoolId, $payload);

        Notification::make()
            ->title('Theme saved successfully')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: $this->theme['default_theme_mode'] ?? 'light');
    }

    public function useForEveryone(): void
    {
        $themeService = app(ThemeService::class);
        $payload = array_merge($this->theme, [
            'active_preset' => $this->selectedPreset,
            'secondary_color' => $this->theme['accent_color'] ?? $this->theme['secondary_color'] ?? '#C9A25A',
        ]);

        $this->theme = $themeService->applyThemeToEveryone($payload);

        Notification::make()
            ->title('Theme applied for everyone')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: $this->theme['default_theme_mode'] ?? 'light');
    }

    public function resetThemeDefaults(): void
    {
        $user = Auth::user();
        $themeService = app(ThemeService::class);
        $schoolId = ($user && $user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) ? null : $user?->school_id;

        $this->theme = $themeService->resetThemeDefaults($schoolId);
        $this->selectedPreset = 'School Navy';

        Notification::make()
            ->title('Theme reset to School Navy defaults')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: 'light');
    }

    public function getPresets(): array
    {
        return [
            'School Navy' => ThemeService::DEFAULT_THEME,
            'Royal Blue' => array_merge(ThemeService::DEFAULT_THEME, [
                'primary_color' => '#3C5890',
                'process_btn_bg' => '#3C5890',
                'process_btn_hover_bg' => '#2E4470',
                'cancel_btn_text' => '#3C5890',
                'dropdown_active_text' => '#3C5890',
                'subtab_active_bg' => '#3C5890',
                'sidebar_active_color' => '#3C5890',
                'shadow_color' => '#3C5890',
            ]),
            'Emerald Gold' => array_merge(ThemeService::DEFAULT_THEME, [
                'primary_color' => '#065F46',
                'process_btn_bg' => '#065F46',
                'process_btn_hover_bg' => '#044E3A',
                'cancel_btn_text' => '#065F46',
                'dropdown_active_text' => '#065F46',
                'subtab_active_bg' => '#065F46',
                'sidebar_active_color' => '#065F46',
                'shadow_color' => '#065F46',
            ]),
            'Indigo Sky' => array_merge(ThemeService::DEFAULT_THEME, [
                'primary_color' => '#4F46E5',
                'accent_color' => '#0EA5E9',
                'secondary_color' => '#0EA5E9',
                'sidebar_icon_color' => '#4F46E5',
                'icon_color' => '#4F46E5',
                'process_btn_bg' => '#4F46E5',
                'process_btn_hover_bg' => '#4338CA',
                'cancel_btn_text' => '#4F46E5',
                'dropdown_active_text' => '#4F46E5',
                'subtab_active_bg' => '#4F46E5',
                'sidebar_active_color' => '#4F46E5',
                'shadow_color' => '#4F46E5',
            ]),
        ];
    }

    public function render()
    {
        return view('livewire.theme-drawer');
    }
}
