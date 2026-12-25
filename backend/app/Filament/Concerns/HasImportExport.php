<?php

namespace App\Filament\Concerns;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait HasImportExport
{
    protected function getImportExportActions(bool $allowImport = true): array
    {
        $actions = [
            Action::make('export_xlsx')
                ->label('Export Excel (.xlsx)')
                ->icon('heroicon-o-table-cells')
                ->action(fn (): StreamedResponse => $this->streamSpreadsheetExport('xlsx')),

            Action::make('export_csv')
                ->label('Export CSV (.csv)')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn (): StreamedResponse => $this->streamSpreadsheetExport('csv')),

            Action::make('export_pdf')
                ->label('Print / Save PDF')
                ->icon('heroicon-o-printer')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
        ];

        if ($allowImport) {
            $actions[] = Action::make('download_template')
                ->label('Download Import Template')
                ->icon('heroicon-o-document-arrow-down')
                ->action(fn (): StreamedResponse => $this->streamImportTemplate());

            $actions[] = Action::make('import_spreadsheet')
                ->label('Import Excel / CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('file')
                        ->label('Upload .xlsx or .csv file')
                        ->acceptedFileTypes([
                            'text/csv',
                            'text/plain',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ])
                        ->disk('local')
                        ->directory('imports')
                        ->required(),
                ])
                ->action(fn (array $data) => $this->handleSpreadsheetImport($data['file']));
        }

        return [
            ActionGroup::make($actions)
                ->label('Import / Export')
                ->icon('heroicon-o-arrows-up-down')
                ->button()
                ->color('gray'),
        ];
    }

    protected function getTransferModelClass(): string
    {
        return static::getResource()::getModel();
    }

    protected function getExportColumns(): array
    {
        $modelClass = $this->getTransferModelClass();
        /** @var Model $instance */
        $instance = new $modelClass;
        $fillable = $instance->getFillable();

        return array_values(array_filter(
            $fillable,
            fn (string $col): bool => ! in_array($col, ['password', 'remember_token', 'school_id'], true)
        ));
    }

    protected function streamSpreadsheetExport(string $format): StreamedResponse
    {
        $modelClass = $this->getTransferModelClass();
        $columns = $this->getExportColumns();
        if (empty($columns)) {
            $columns = ['id'];
        }

        $records = $this->getFilteredTableQuery()->get();
        $slug = Str::slug(class_basename($modelClass));

        if ($format === 'xlsx') {
            return response()->streamDownload(function () use ($columns, $records) {
                $tmpPath = tempnam(sys_get_temp_dir(), 'export_') . '.xlsx';
                $writer = new XlsxWriter;
                $writer->openToFile($tmpPath);
                $writer->addRow(Row::fromValues($columns));

                foreach ($records as $record) {
                    $row = array_map(function (string $col) use ($record) {
                        $val = data_get($record, $col);
                        if (is_bool($val)) {
                            return $val ? '1' : '0';
                        }
                        if ($val instanceof \BackedEnum) {
                            return $val->value;
                        }

                        return is_scalar($val) ? (string) $val : '';
                    }, $columns);
                    $writer->addRow(Row::fromValues($row));
                }

                $writer->close();
                readfile($tmpPath);
                @unlink($tmpPath);
            }, "{$slug}-export.xlsx", [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return response()->streamDownload(function () use ($columns, $records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns);
            foreach ($records as $record) {
                $row = array_map(function (string $col) use ($record) {
                    $val = data_get($record, $col);
                    if (is_bool($val)) {
                        return $val ? '1' : '0';
                    }
                    if ($val instanceof \BackedEnum) {
                        return $val->value;
                    }

                    return is_scalar($val) ? (string) $val : '';
                }, $columns);
                fputcsv($out, $row);
            }
            fclose($out);
        }, "{$slug}-export.csv");
    }

    protected function streamImportTemplate(): StreamedResponse
    {
        $modelClass = $this->getTransferModelClass();
        $columns = $this->getExportColumns();
        $slug = Str::slug(class_basename($modelClass));

        return response()->streamDownload(function () use ($columns) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns);
            fclose($out);
        }, "{$slug}-template.csv");
    }

    protected function handleSpreadsheetImport(string $storedPath): void
    {
        $fullPath = Storage::disk('local')->path($storedPath);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $modelClass = $this->getTransferModelClass();
        /** @var Model $instance */
        $instance = new $modelClass;
        $fillable = $instance->getFillable();
        $schoolId = Auth::user()?->school_id;

        $reader = $ext === 'xlsx' ? new XlsxReader : new CsvReader;
        $reader->open($fullPath);

        $headers = null;
        $imported = 0;

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $cells = $row->toArray();
                if ($headers === null) {
                    $headers = array_map(fn ($h) => Str::snake(trim((string) $h)), $cells);
                    continue;
                }

                $payload = [];
                foreach ($headers as $idx => $col) {
                    if ($col !== '' && in_array($col, $fillable, true)) {
                        $val = $cells[$idx] ?? null;
                        $payload[$col] = $val === '' ? null : $val;
                    }
                }

                if (empty($payload)) {
                    continue;
                }

                if ($schoolId !== null && in_array('school_id', $fillable, true) && ! isset($payload['school_id'])) {
                    $payload['school_id'] = $schoolId;
                }

                $modelClass::create($payload);
                $imported++;
            }
            break;
        }

        $reader->close();
        Storage::disk('local')->delete($storedPath);

        Notification::make()
            ->title("Imported {$imported} record(s) successfully")
            ->success()
            ->send();
    }
}
