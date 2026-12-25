<?php

namespace App\Filament\Resources\LibraryBooks\Pages;

use App\Filament\Resources\LibraryBooks\LibraryBookResource;
use Filament\Actions\CreateAction;
use App\Filament\Concerns\HasImportExport;
use Filament\Resources\Pages\ListRecords;

class ListLibraryBooks extends ListRecords
{
    use HasImportExport;

    protected static string $resource = LibraryBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getImportExportActions(),
            CreateAction::make(),
        ];
    }
}
