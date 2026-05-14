<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Active listings', Property::approved()->count())
                ->description('Properties visible to buyers')
                ->color('success'),
            Stat::make('Pending approvals', Property::pending()->count())
                ->description('Waiting for admin review')
                ->color('warning'),
            Stat::make('Total leads', Lead::count())
                ->description('All leads in the CRM')
                ->color('primary'),
            Stat::make('Active agents', User::query()->role('agent')->where('is_active_agent', true)->count())
                ->description('Agents covering the market')
                ->color('info'),
        ];
    }
}
