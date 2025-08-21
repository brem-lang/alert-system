<?php

namespace App\Filament\Resources\Alerts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AlertsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->weight(FontWeight::Bold)
                    ->searchable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(
                        fn (string $state): string => match ($state) {
                            'alert' => 'success',
                            'event' => 'warning',
                            'announcement' => 'danger',
                        }
                    )
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('user.name')
                    ->weight(FontWeight::Bold)
                    ->label('Author'),
                TextColumn::make('created_at')
                    ->dateTime('F j, Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
