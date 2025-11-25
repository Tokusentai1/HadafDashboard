<?php

namespace App\Filament\Resources\OrderResource\Pages;

use Maatwebsite\Excel\Validators\ValidationException;
use App\Filament\Resources\OrderResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Forms\Components\View;
use App\Imports\MasterOrderImport;
use Filament\Actions;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('import')
                ->label(__('orderFields.importOrder'))
                ->form([
                    FileUpload::make('file')
                        ->label(__('import.file'))
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                        ->helperText(__('import.acceptedFileTypes'))
                        ->storeFiles(false)
                        ->required(),
                    View::make('filament.pages.order-template'),
                ])
                ->action(
                    function (array $data) {
                        try {
                            Excel::import(new MasterOrderImport, $data['file']);
                            Notification::make()
                                ->title(__('import.success'))
                                ->success()
                                ->send();
                        } catch (ValidationException $e) {
                            $failures = $e->failures();
                            $rowWithErrors = collect($failures)->map(fn($failure) => $failure->row())->implode(', ');
                            Notification::make()
                                ->title(__('import.failure'))
                                ->body(__('import.importFailedRows', ['row' => $rowWithErrors]))
                                ->danger()
                                ->send();
                            foreach ($failures as $failure) {
                                $messages = implode(', ', $failure->errors());
                                Notification::make()
                                    ->body($messages)
                                    ->danger()
                                    ->persistent()
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title(__('import.failure'))
                                ->body(__("import.error") . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }
                ),
        ];
    }
}
