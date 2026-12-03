<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConvenienceStoreOpsRecord;
use App\Models\ConvenienceStoreOpsParty;
use App\Models\ConvenienceStoreOpsCash;
use App\Models\ConvenienceStoreOpsCrew;
use App\Models\ConvenienceStoreOpsSupply;
use App\Models\ConvenienceStoreOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Convenience Store', (string) ConvenienceStoreOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Convenience Store', (string) ConvenienceStoreOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbushall', (string) ConvenienceStoreOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) ConvenienceStoreOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Convenience Store', (string) ConvenienceStoreOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbushall', (string) ConvenienceStoreOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
