<?php

namespace App\Filament\DeskWidgets;

use App\Models\PropertyNotificationRecord;
use App\Models\PropertyNotificationParty;
use App\Models\PropertyNotificationCash;
use App\Models\PropertyNotificationCrew;
use App\Models\PropertyNotificationSupply;
use App\Models\PropertyNotificationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Property Notification', (string) PropertyNotificationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Property Notification', (string) PropertyNotificationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldentable', (string) PropertyNotificationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) PropertyNotificationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Property Notification', (string) PropertyNotificationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldentable', (string) PropertyNotificationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
