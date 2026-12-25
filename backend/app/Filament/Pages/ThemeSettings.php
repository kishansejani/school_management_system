<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Services\ThemeService;
use Filament\Forms\Components\ColorPicker;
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

    protected static ?string $navigationLabel = 'Theme & Razorpay Settings';

    protected static ?string $title = 'Theme, Color Codes & Payment Gateway';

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
            $service->getRazorpayConfig($schoolId),
        );

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Main System Colors (Buttons & Accents)')
                    ->description('These 2 main colors control all Primary and Secondary buttons, links, and accents across the entire system.')
                    ->columns(2)
                    ->schema([
                        ColorPicker::make('primary_color')
                            ->label('Primary Color (Primary Buttons & Active States)')
                            ->required(),
                        ColorPicker::make('secondary_color')
                            ->label('Secondary Color (Secondary Buttons & Accents)')
                            ->required(),
                    ]),
                Section::make('Sidebar & Header Colors')
                    ->description('Customize the navigation sidebar and top header bar colors.')
                    ->columns(2)
                    ->schema([
                        ColorPicker::make('sidebar_bg_color')->label('Sidebar Background Color')->required(),
                        ColorPicker::make('sidebar_text_color')->label('Sidebar Text & Icon Color')->required(),
                        ColorPicker::make('header_bg_color')->label('Header Background Color')->required(),
                        ColorPicker::make('header_text_color')->label('Header Text Color')->required(),
                    ]),
                Section::make('Appearance Mode')
                    ->columns(2)
                    ->schema([
                        Select::make('default_theme_mode')
                            ->label('System Theme Mode')
                            ->options([
                                'light' => 'Light Mode',
                                'dark' => 'Dark Mode',
                                'system' => 'Follow System',
                            ])
                            ->required(),
                        Toggle::make('dark_mode_enabled')
                            ->label('Allow Light / Dark Mode Switcher'),
                    ]),
                Section::make('Razorpay Payment Gateway (Test / Live)')
                    ->description('Configure your Razorpay Key ID, Key Secret, and Webhook Secret for fee payments.')
                    ->columns(2)
                    ->schema([
                        Select::make('razorpay_mode')
                            ->label('Gateway Mode')
                            ->options([
                                'test' => 'Test Mode',
                                'live' => 'Live Mode',
                            ])
                            ->default('test')
                            ->required(),
                        TextInput::make('razorpay_key_id')
                            ->label('Razorpay Key ID (e.g. rzp_test_...)')
                            ->maxLength(120),
                        TextInput::make('razorpay_key_secret')
                            ->label('Razorpay Key Secret')
                            ->password()
                            ->revealable()
                            ->maxLength(120),
                        TextInput::make('razorpay_webhook_secret')
                            ->label('Razorpay Webhook Secret')
                            ->password()
                            ->revealable()
                            ->maxLength(120),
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

        $themeService->updateRazorpayConfig($schoolId, $state);

        Notification::make()
            ->title('Theme & Razorpay Settings Saved')
            ->success()
            ->send();

        $this->dispatch('sms-theme-updated', mode: $state['default_theme_mode'] ?? 'light');
    }
}
