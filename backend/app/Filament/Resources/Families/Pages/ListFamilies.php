<?php

namespace App\Filament\Resources\Families\Pages;

use App\Filament\Resources\Families\FamilyResource;
use App\Models\ParentProfile;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListFamilies extends ListRecords
{
    protected static string $resource = FamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_csv')
                ->label('Export Excel / CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function (): StreamedResponse {
                    $families = ParentProfile::with(['user', 'students'])->get();

                    return response()->streamDownload(function () use ($families) {
                        $out = fopen('php://output', 'w');
                        fputcsv($out, ['Family Name', 'Email', 'Phone', 'Children Count', 'Address']);
                        foreach ($families as $f) {
                            fputcsv($out, [
                                $f->user?->name,
                                $f->user?->email,
                                $f->user?->phone,
                                $f->students->count(),
                                $f->address,
                            ]);
                        }
                        fclose($out);
                    }, 'families-export.csv');
                }),
            Action::make('print_pdf')
                ->label('Print / PDF')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
        ];
    }
}
