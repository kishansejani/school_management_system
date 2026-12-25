<?php

namespace App\Providers;

use App\Services\TenantContext;
use App\Services\ThemeService;
use Filament\Actions\Action;
use Filament\Tables\Table;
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
        Table::configureUsing(function (Table $table): void {
            $table
                ->paginated([10, 20, 50, 100])
                ->defaultPaginationPageOption(10)
                ->reorderableColumns()
                ->deferColumnManager(false)
                ->striped()
                ->pushHeaderActions([
                    Action::make('print_pdf')
                        ->label('PDF / Print')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->extraAttributes(['onclick' => 'window.print(); return false;']),
                ]);
        });
    }
}
