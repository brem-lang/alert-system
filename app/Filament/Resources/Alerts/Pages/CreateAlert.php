<?php

namespace App\Filament\Resources\Alerts\Pages;

use App\Events\AlertPosted;
use App\Filament\Resources\Alerts\AlertResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateAlert extends CreateRecord
{
    protected static string $resource = AlertResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = Auth::id();

        $created = $this->getModel()::create($data);

        return $created;
    }

    protected function afterCreate(): void
    {
        broadcast(new AlertPosted($this->record));
    }
}
