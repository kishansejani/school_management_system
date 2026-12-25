<?php

namespace App\Filament\Resources\Standards\Pages;

use App\Filament\Resources\Standards\StandardResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;

class ListStandards extends ListRecords
{
    use HasImportExport;

    protected static string $resource = StandardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getImportExportActions(),
            CreateAction::make(),
        ];
    }
}
