<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Services\ThemeService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ThemeSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-swatch';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Theme Customizer';

    protected static ?string $title = 'Theme Customizer';

    protected string $view = 'filament.pages.theme-settings';

    public ?array $data = [];

    public array $theme = [];

    public string $selectedPreset = 'School Navy';

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->hasRole(UserRole::SuperAdmin) || $user->hasRole(UserRole::SchoolAdmin));
    }

    public function mount(): void
    {
        $schoolId = Auth::user()?->school_id;
        $service = app(ThemeService::class);

        $this->theme = $service->getThemeForSchool($schoolId);
        $this->selectedPreset = $this->theme['active_preset'] ?? 'School Navy';

        $state = array_merge(
            $service->getBranding($schoolId),
            $service->getRazorpayConfig($schoolId),
        );

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Branding')
                    ->description('Configure school name, sidebar subtitle, logo, and browser favicon.')
                    ->collapsible()
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('brand_name')->label('School Name')->required()->maxLength(120),
                        TextInput::make('sidebar_subtitle')->label('Sidebar Subtitle')->default('SCHOOL MANAGEMENT. SIMPLIFIED.')->maxLength(80),
                        FileUpload::make('logo_path')
                            ->label('School Logo')
                            ->image()
                            ->imagePreviewHeight('90')
                            ->disk('public')
                            ->directory('branding'),
                        FileUpload::make('favicon_path')
                            ->label('Browser Favicon')
                            ->image()
                            ->imagePreviewHeight('90')
                            ->disk('public')
                            ->directory('branding'),
                    ]),
                Section::make('Razorpay Payment Gateway (Test / Live)')
                    ->collapsible()
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        Select::make('razorpay_mode')
                            ->label('Gateway Mode')
                            ->options(['test' => 'Test Mode', 'live' => 'Live Mode'])
                            ->default('test')
                            ->required(),
                        TextInput::make('razorpay_key_id')->label('Razorpay Key ID')->maxLength(120),
                        TextInput::make('razorpay_key_secret')->label('Razorpay Key Secret')->password()->revealable()->maxLength(120),
                        TextInput::make('razorpay_webhook_secret')->label('Razorpay Webhook Secret')->password()->revealable()->maxLength(120),
                    ]),
            ])
            ->statePath('data');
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
        $themeService = app(ThemeService::class);
        $schoolId = ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) ? null : $user->school_id;

        $payload = array_merge($this->theme, [
            'active_preset' => $this->selectedPreset,
            'secondary_color' => $this->theme['accent_color'] ?? $this->theme['secondary_color'] ?? '#C9A25A',
        ]);

        if ($schoolId === null) {
            $this->theme = $themeService->updateSystemTheme($payload);
        } else {
            $this->theme = $themeService->updateSchoolTheme($schoolId, $payload);
        }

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
        $schoolId = ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) ? null : $user->school_id;

        $this->theme = $themeService->resetThemeDefaults($schoolId);
        $this->selectedPreset = 'School Navy';

        Notification::make()
            ->title('Theme reset to School Navy defaults')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: 'light');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $user = Auth::user();
        $themeService = app(ThemeService::class);
        $schoolId = ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) ? null : $user->school_id;

        $themeService->updateBranding($schoolId, $state);
        $themeService->updateRazorpayConfig($schoolId, $state);

        Notification::make()
            ->title('Branding & Payment Settings Saved')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: $this->theme['default_theme_mode'] ?? 'light');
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
}
