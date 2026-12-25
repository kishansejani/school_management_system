<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Services\ThemeService;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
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

    protected static ?string $navigationLabel = 'Theme & Color Codes';

    protected static ?string $title = 'Theme & Color Code Settings';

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
        $theme = app(ThemeService::class)->getThemeForSchool($schoolId);

        $this->form->fill($theme);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Brand & Semantic Colors')
                    ->description('Control the primary, secondary, and status color codes used across Web Portals and Mobile Apps.')
                    ->columns(3)
                    ->schema([
                        ColorPicker::make('primary_color')->label('Primary Color')->required(),
                        ColorPicker::make('secondary_color')->label('Secondary Color')->required(),
                        ColorPicker::make('accent_color')->label('Accent Color')->required(),
                        ColorPicker::make('success_color')->label('Success Color')->required(),
                        ColorPicker::make('warning_color')->label('Warning Color')->required(),
                        ColorPicker::make('danger_color')->label('Danger Color')->required(),
                        ColorPicker::make('info_color')->label('Info Color')->required(),
                    ]),
                Section::make('Layout & Navigation Colors')
                    ->columns(2)
                    ->schema([
                        ColorPicker::make('sidebar_bg_color')->label('Sidebar Background')->required(),
                        ColorPicker::make('sidebar_text_color')->label('Sidebar Text')->required(),
                        ColorPicker::make('header_bg_color')->label('Header Background')->required(),
                        ColorPicker::make('header_text_color')->label('Header Text')->required(),
                    ]),
                Section::make('Appearance Mode')
                    ->columns(2)
                    ->schema([
                        Select::make('default_theme_mode')
                            ->label('Default Theme Mode')
                            ->options([
                                'light' => 'Light Mode',
                                'dark' => 'Dark Mode',
                                'system' => 'Follow System',
                            ])
                            ->required(),
                        Toggle::make('dark_mode_enabled')
                            ->label('Allow Dark Mode Switching'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $user = Auth::user();
        $themeService = app(ThemeService::class);

        if ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) {
            $themeService->updateSystemTheme($state);
        } else {
            $themeService->updateSchoolTheme($user->school_id, $state);
        }

        Notification::make()
            ->title('Theme & Color Codes Saved')
            ->success()
            ->send();
    }
}
