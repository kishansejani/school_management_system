<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Services\ThemeService;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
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

        $menuOrder = collect($theme['sidebar_menu_order'] ?? ThemeService::DEFAULT_SIDEBAR_ORDER)
            ->map(fn (string $label) => ['label' => $label])
            ->values()
            ->all();

        $theme['sidebar_menu_items'] = $menuOrder;

        $this->form->fill($theme);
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
                Section::make('Sidebar Menu Order')
                    ->description('Drag and drop items up or down to customize the sidebar menu order.')
                    ->schema([
                        Repeater::make('sidebar_menu_items')
                            ->label('Menu Groups')
                            ->schema([
                                TextInput::make('label')
                                    ->label('Menu Group')
                                    ->disabled()
                                    ->dehydrated(),
                            ])
                            ->reorderable()
                            ->reorderableWithDragAndDrop()
                            ->addable(false)
                            ->deletable(false)
                            ->columns(1),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $user = Auth::user();
        $themeService = app(ThemeService::class);

        if (isset($state['sidebar_menu_items']) && is_array($state['sidebar_menu_items'])) {
            $state['sidebar_menu_order'] = collect($state['sidebar_menu_items'])
                ->pluck('label')
                ->filter()
                ->values()
                ->all();
            unset($state['sidebar_menu_items']);
        }

        if ($user->hasRole(UserRole::SuperAdmin) && $user->school_id === null) {
            $themeService->updateSystemTheme($state);
        } else {
            $themeService->updateSchoolTheme($user->school_id, $state);
        }

        $mode = $state['default_theme_mode'] ?? 'light';

        $this->dispatch('sms-theme-updated', mode: $mode);
    }
}
