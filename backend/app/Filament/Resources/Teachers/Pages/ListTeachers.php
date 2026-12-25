<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTeachers extends ListRecords
{
    use HasImportExport;

    protected static string $resource = TeacherResource::class;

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
            'active' => Tab::make('Active')->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', true)),
            'inactive' => Tab::make('Inactive')->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', false)),
        ];
    }
}
