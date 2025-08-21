<?php

namespace App\Filament\Resources\Alerts\Schemas;

use App\Filament\Infolists\Components\MapEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class AlertInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(4)
                    ->schema([
                        TextEntry::make('user.name'),
                        TextEntry::make('title')
                            ->weight(FontWeight::Bold),
                        TextEntry::make('type')
                            ->badge()
                            ->color(
                                fn (string $state): string => match ($state) {
                                    'alert' => 'success',
                                    'event' => 'warning',
                                    'announcement' => 'danger',
                                }
                            )
                            ->formatStateUsing(fn ($state) => ucfirst($state)),
                        TextEntry::make('severity')
                            ->badge()
                            ->color(
                                fn (string $state): string => match ($state) {
                                    'info' => 'Info',
                                    'warning' => 'Warning',
                                    'danger' => 'Danger',
                                }
                            )
                            ->visible(fn ($state) => ! is_null($state))
                            ->formatStateUsing(fn ($state) => ucfirst($state)),
                        TextEntry::make('event_at')
                            ->visible(fn ($state) => ! is_null($state))
                            ->dateTime('F j, Y'),
                        MapEntry::make('location')
                            ->label('Location Map')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
