<?php

namespace App\Providers;

use App\Services\TenantContext;
use App\Services\ThemeService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);
        $this->app->singleton(ThemeService::class);
    }

    public function boot(): void
    {
        CreateRecord::disableCreateAnother();
        EditAction::configureUsing(fn (EditAction $action): EditAction => $action->iconButton());
        DeleteAction::configureUsing(fn (DeleteAction $action): DeleteAction => $action->iconButton()->successNotificationTitle('Record deleted successfully'));
        Select::configureUsing(fn (Select $select): Select => $select->native(false));
        TextColumn::configureUsing(fn (TextColumn $column): TextColumn => $column->toggleable());

        Table::configureUsing(function (Table $table): void {
            $table
                ->paginated([10, 20, 50, 100])
                ->defaultPaginationPageOption(10)
                ->deferColumnManager(false)
                ->striped(false)
                ->columnManagerTriggerAction(fn (Action $action): Action => $action
                    ->label('Columns')
                    ->button()
                    ->color('gray')
                    ->icon('heroicon-o-view-columns')
                );
        });

        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_END,
            fn (): HtmlString => new HtmlString(view('filament.theme.table-toolbar-end')->render())
        );
    }
}
