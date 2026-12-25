<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPayments extends ListRecords
{
    use HasImportExport;

    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getImportExportActions(),
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'pending' => Tab::make('Pending')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending')),
            'paid' => Tab::make('Paid')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'paid')),
            'failed' => Tab::make('Failed')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'failed')),
            'refunded' => Tab::make('Refunded')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'refunded')),
        ];
    }
}
