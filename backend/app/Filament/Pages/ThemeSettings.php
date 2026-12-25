<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Services\ThemeService;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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

    protected static ?string $navigationLabel = 'Theme & Branding';

    protected static ?string $title = 'School Branding, Theme & Payment Settings';

    protected string $view = 'filament.pages.theme-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->hasRole(UserRole::SuperAdmin) || $user->hasRole(UserRole::SchoolAdmin));
    }

    public function mount(): void
    {
        $schoolId = Auth::user()?->school_id;
        $service = app(ThemeService::class);
        $state = array_merge(
            $service->getThemeForSchool($schoolId),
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
                    ->columns(2)
                    ->schema([
                        TextInput::make('brand_name')->label('School Name')->required()->maxLength(120),
                        TextInput::make('sidebar_subtitle')->label('Sidebar Subtitle')->default('School Management')->maxLength(80),
                        FileUpload::make('logo_path')
                            ->label('School Logo')
                            ->image()
                            ->disk('public')
                            ->directory('branding'),
                        FileUpload::make('favicon_path')
                            ->label('Browser Favicon')
                            ->image()
                            ->disk('public')
                            ->directory('branding'),
                    ]),
                Section::make('Theme Customizer (Colors)')
                    ->description('Control the Active/Primary color, Accent/Icon gold color, Sidebar colors, and Header colors.')
                    ->columns(3)
                    ->schema([
                        ColorPicker::make('primary_color')->label('Active / Primary Color')->required(),
                        ColorPicker::make('secondary_color')->label('Accent / Secondary Color')->required(),
                        ColorPicker::make('sidebar_icon_color')->label('Sidebar & Action Icon Color')->required(),
                        ColorPicker::make('sidebar_bg_color')->label('Sidebar Background')->required(),
                        ColorPicker::make('sidebar_text_color')->label('Sidebar Text Color')->required(),
                        ColorPicker::make('sidebar_active_color')->label('Sidebar Active Pill Color')->required(),
                        ColorPicker::make('header_bg_color')->label('Header Background')->required(),
                        ColorPicker::make('header_text_color')->label('Header Text Color')->required(),
                        Select::make('default_theme_mode')
                            ->label('Appearance')
                            ->options([
                                'light' => 'Light',
                                'dark' => 'Dark',
                                'system' => 'Auto (System)',
                            ])
                            ->required(),
                        Toggle::make('dark_mode_enabled')->label('Allow Dark Mode Switcher'),
                    ]),
                Section::make('Razorpay Payment Gateway (Test / Live)')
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

    public function save(): void
    {
        $state = $this->form->getState();
        $user = Auth::user();
        $themeService = app(ThemeService::class);
        $schoolId = ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) ? null : $user->school_id;

        if ($schoolId === null) {
            $themeService->updateSystemTheme($state);
        } else {
            $themeService->updateSchoolTheme($schoolId, $state);
        }

        $themeService->updateBranding($schoolId, $state);
        $themeService->updateRazorpayConfig($schoolId, $state);

        Notification::make()
            ->title('Branding, Theme & Settings Saved')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: $state['default_theme_mode'] ?? 'light');
    }

    public function applyPreset(string $preset): void
    {
        $presets = [
            'default' => ['primary_color' => '#0F1E3D', 'secondary_color' => '#C9A25A', 'sidebar_icon_color' => '#C9A25A', 'sidebar_active_color' => '#0F1E3D', 'sidebar_bg_color' => '#FFFFFF', 'sidebar_text_color' => '#3C3C43', 'default_theme_mode' => 'light'],
            'royal' => ['primary_color' => '#3C5890', 'secondary_color' => '#C9A25A', 'sidebar_icon_color' => '#C9A25A', 'sidebar_active_color' => '#3C5890', 'sidebar_bg_color' => '#FFFFFF', 'sidebar_text_color' => '#3C3C43', 'default_theme_mode' => 'light'],
            'emerald' => ['primary_color' => '#065F46', 'secondary_color' => '#D97706', 'sidebar_icon_color' => '#D97706', 'sidebar_active_color' => '#065F46', 'sidebar_bg_color' => '#FFFFFF', 'sidebar_text_color' => '#3C3C43', 'default_theme_mode' => 'light'],
            'indigo' => ['primary_color' => '#4F46E5', 'secondary_color' => '#0EA5E9', 'sidebar_icon_color' => '#4F46E5', 'sidebar_active_color' => '#4F46E5', 'sidebar_bg_color' => '#FFFFFF', 'sidebar_text_color' => '#3C3C43', 'default_theme_mode' => 'light'],
        ];

        if (! isset($presets[$preset])) {
            return;
        }

        $this->data = array_merge($this->data ?? [], $presets[$preset]);
        $this->save();
    }
}
