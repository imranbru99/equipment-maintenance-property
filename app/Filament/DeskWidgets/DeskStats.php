<?php

namespace App\Filament\DeskWidgets;

use App\Models\EquipmentMaintenancePropertyRecord;
use App\Models\EquipmentMaintenancePropertyParty;
use App\Models\EquipmentMaintenancePropertyCash;
use App\Models\EquipmentMaintenancePropertyCrew;
use App\Models\EquipmentMaintenancePropertySupply;
use App\Models\EquipmentMaintenancePropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Equipment Maintenance Property', (string) EquipmentMaintenancePropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Equipment Maintenance Property', (string) EquipmentMaintenancePropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgetable', (string) EquipmentMaintenancePropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) EquipmentMaintenancePropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Equipment Maintenance Property', (string) EquipmentMaintenancePropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgetable', (string) EquipmentMaintenancePropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
