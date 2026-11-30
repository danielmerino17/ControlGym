<?php

namespace App\Filament\Resources\MetodoPagos\Pages;

use App\Filament\Resources\MetodoPagos\MetodoPagoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMetodoPago extends CreateRecord
{
    protected static string $resource = MetodoPagoResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return '¡Método de pago registrado correctamente!';
    }
}