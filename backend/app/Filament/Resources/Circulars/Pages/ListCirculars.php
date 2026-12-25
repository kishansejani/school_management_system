<?php

namespace App\Filament\Resources\Circulars\Pages;

use App\Filament\Resources\Circulars\CircularResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;

class ListCirculars extends ListRecords
{
    use HasImportExport;

    protected static string $resource = CircularResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getImportExportActions(),
            CreateAction::make(),
        ];
    }
}
