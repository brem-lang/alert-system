<?php

namespace App\Providers;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Section::configureUsing(function (Section $section): void {
            $section
                ->columnSpanFull()
                ->columns(2);
        });

        Tabs::configureUsing(function (Tabs $tabs): void {
            $tabs
                ->columnSpanFull()
                ->columns(2);
        });
    }
}
