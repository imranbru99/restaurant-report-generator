<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantReportGeneratorRecord;
use App\Models\RestaurantReportGeneratorParty;
use App\Models\RestaurantReportGeneratorCash;
use App\Models\RestaurantReportGeneratorCrew;
use App\Models\RestaurantReportGeneratorSupply;
use App\Models\RestaurantReportGeneratorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Report Generator', (string) RestaurantReportGeneratorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Report Generator', (string) RestaurantReportGeneratorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchordesk', (string) RestaurantReportGeneratorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) RestaurantReportGeneratorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Report Generator', (string) RestaurantReportGeneratorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchordesk', (string) RestaurantReportGeneratorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
