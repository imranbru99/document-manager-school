<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocumentManagerSchoolRecord;
use App\Models\DocumentManagerSchoolParty;
use App\Models\DocumentManagerSchoolCash;
use App\Models\DocumentManagerSchoolCrew;
use App\Models\DocumentManagerSchoolSupply;
use App\Models\DocumentManagerSchoolDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Document Manager School', (string) DocumentManagerSchoolRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Document Manager School', (string) DocumentManagerSchoolParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Stoneroom', (string) DocumentManagerSchoolCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) DocumentManagerSchoolCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Document Manager School', (string) DocumentManagerSchoolSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stoneroom', (string) DocumentManagerSchoolDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
