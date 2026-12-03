<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

abstract class InvitationStatsOverview extends StatsOverviewWidget
{
    // How often the dashboard numbers refresh.
    protected ?string $pollingInterval = '5s';

    protected static bool $isLazy = false;

    protected int|array|null $columns = ['@xl' => 5, '!@lg' => 5];

    abstract protected function invitations(): Builder;

    protected function getStats(): array
    {
        $counts = $this->invitations()
            ->toBase()
            ->selectRaw('attendance_status, count(*) as total')
            ->groupBy('attendance_status')
            ->pluck('total', 'attendance_status');

        return [
            Stat::make(__('Total Invited'), $counts->sum()),
            Stat::make(__('Attending'), $counts->get('attending', 0)),
            Stat::make(__('Representative'), $counts->get('representative_attending', 0)),
            Stat::make(__('Not Attending'), $counts->get('not_attending', 0)),
            Stat::make(__('Pending'), $counts->get('pending', 0)),
        ];
    }
}
