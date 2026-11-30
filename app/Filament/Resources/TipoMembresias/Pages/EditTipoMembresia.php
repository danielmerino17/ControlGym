<?php

namespace App\Filament\Resources\TipoMembresias\Pages;

use App\Filament\Resources\TipoMembresias\TipoMembresiaResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditTipoMembresia extends EditRecord
{
    protected static string $resource = TipoMembresiaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->modalHeading('Eliminar Tipo de Membresía')
                ->modalDescription('¿Estás seguro de que deseas eliminar este plan?')
                ->modalSubmitActionLabel('Sí, eliminar')
                ->successNotificationTitle('¡Tipo de membresía eliminado correctamente!')
                ->before(function ($record, DeleteAction $action) {
                    if ($record->membresias()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('No se puede eliminar')
                            ->body('Este plan tiene membresías asociadas. Mejor desactívalo con el interruptor "Disponible para contratación".')
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationMessage(): ?string
    {
        return '¡Tipo de membresía actualizado correctamente!';
    }
}