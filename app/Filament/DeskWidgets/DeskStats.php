<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicGrowthDashboardRecord;
use App\Models\ClinicGrowthDashboardParty;
use App\Models\ClinicGrowthDashboardCash;
use App\Models\ClinicGrowthDashboardCrew;
use App\Models\ClinicGrowthDashboardSupply;
use App\Models\ClinicGrowthDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Growth Dashboard', (string) ClinicGrowthDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Growth Dashboard', (string) ClinicGrowthDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverandco', (string) ClinicGrowthDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) ClinicGrowthDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Growth Dashboard', (string) ClinicGrowthDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverandco', (string) ClinicGrowthDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
