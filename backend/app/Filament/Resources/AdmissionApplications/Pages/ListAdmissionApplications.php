<?php

namespace App\Filament\Resources\AdmissionApplications\Pages;

use App\Filament\Resources\AdmissionApplications\AdmissionApplicationResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListAdmissionApplications extends ListRecords
{
    use HasImportExport;

    protected static string $resource = AdmissionApplicationResource::class;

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
            'draft' => Tab::make('Draft')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'draft')),
            'submitted' => Tab::make('Submitted')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'submitted')),
            'under_review' => Tab::make('Under Review')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'under_review')),
            'approved' => Tab::make('Approved')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'approved')),
        ];
    }
}
