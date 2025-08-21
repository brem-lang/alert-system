<?php

namespace App\Filament\Resources\Alerts\Pages;

use App\Filament\Resources\Alerts\AlertResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListAlerts extends ListRecords
{
    protected static string $resource = AlertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(),
            'alert' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', 'alert')),
            'event' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', 'event')),
            'announcement' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', 'announcement')),
        ];
    }
}
