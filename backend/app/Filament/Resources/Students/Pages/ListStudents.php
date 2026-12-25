<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListStudents extends ListRecords
{
    use HasImportExport;

    protected static string $resource = StudentResource::class;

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
            'active' => Tab::make('Active')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'active')),
            'inactive' => Tab::make('Inactive')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'inactive')),
            'transferred' => Tab::make('Transferred')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'transferred')),
            'graduated' => Tab::make('Graduated')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'graduated')),
        ];
    }
}
