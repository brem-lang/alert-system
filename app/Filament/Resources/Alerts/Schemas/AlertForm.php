<?php

namespace App\Filament\Resources\Alerts\Schemas;

use App\Filament\Forms\Components\MapPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AlertForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->required(),
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull(),
                        Select::make('type')
                            ->options([
                                'alert' => 'Alert',
                                'event' => 'Event',
                                'announcement' => 'Announcement',
                            ])
                            ->required()
                            ->live(),
                        Select::make('severity')
                            ->options([
                                'info' => 'Info',
                                'warning' => 'Warning',
                                'danger' => 'Danger',
                            ])
                            ->required(fn (Get $get) => $get('type') == 'alert')
                            ->disabled(fn (Get $get) => $get('type') !== 'alert')
                            ->helperText('Only applicable for "Alert" type.'),
                        DateTimePicker::make('event_at')
                            ->label('Event Date/Time')
                            ->required(fn (Get $get) => $get('type') == 'event')
                            ->disabled(fn (Get $get) => $get('type') !== 'event')
                            ->helperText('Only applicable for "Event" type.'),
                        MapPicker::make('location')
                            ->default([])
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
