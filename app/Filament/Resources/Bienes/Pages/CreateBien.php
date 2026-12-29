<?php

namespace App\Filament\Resources\Bienes\Pages;

use App\Filament\Resources\Bienes\BienResource;
use App\Services\BienService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBien extends CreateRecord
{
    protected static string $resource = BienResource::class;

    protected static ?string $title = 'Registrar bien';

    protected string $mensaje = '';

    protected function handleRecordCreation(array $data): Model
    {
        $bienes = app(BienService::class)->registrar($data, auth()->id());

        $this->mensaje = $bienes->count() === 1
            ? "Bien registrado: {$bienes->first()->codigo}"
            : "{$bienes->count()} bienes registrados: {$bienes->first()->codigo} a {$bienes->last()->codigo}";

        return $bienes->first();
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return $this->mensaje;
    }

    protected function getRedirectUrl(): string
    {
        return BienResource::getUrl('index');
    }
}