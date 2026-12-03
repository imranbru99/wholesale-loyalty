<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleLoyaltyRecord;
use App\Models\WholesaleLoyaltyParty;
use App\Models\WholesaleLoyaltyCash;
use App\Models\WholesaleLoyaltyCrew;
use App\Models\WholesaleLoyaltySupply;
use App\Models\WholesaleLoyaltyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Loyalty', (string) WholesaleLoyaltyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Loyalty', (string) WholesaleLoyaltyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerdock', (string) WholesaleLoyaltyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) WholesaleLoyaltyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Loyalty', (string) WholesaleLoyaltySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerdock', (string) WholesaleLoyaltyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
