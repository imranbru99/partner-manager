<?php

namespace App\Filament\DeskWidgets;

use App\Models\PartnerManagerRecord;
use App\Models\PartnerManagerParty;
use App\Models\PartnerManagerCash;
use App\Models\PartnerManagerCrew;
use App\Models\PartnerManagerSupply;
use App\Models\PartnerManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Partner Manager', (string) PartnerManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Partner Manager', (string) PartnerManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietwest', (string) PartnerManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) PartnerManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Partner Manager', (string) PartnerManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietwest', (string) PartnerManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
