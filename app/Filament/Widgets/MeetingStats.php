<?php

namespace App\Filament\Widgets;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Builder;

class MeetingStats extends InvitationStatsOverview
{
    protected static ?int $sort = 2;

    protected function getHeading(): ?string
    {
        return __('Meetings');
    }

    protected function getDescription(): ?string
    {
        return __('Today\'s and upcoming meetings');
    }

    protected function invitations(): Builder
    {
        // Past and cancelled meetings are left out so old guests do not pile up in the totals.
        return Invitation::query()->whereHas('meeting', fn (Builder $query) => $query
            ->whereNull('cancelled_at')
            ->where('starts_at', '>=', now()->startOfDay()));
    }
}
