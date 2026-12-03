<?php

namespace App\Filament\Widgets;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Builder;

class BigEventStats extends InvitationStatsOverview
{
    // Position on the dashboard: the lower number is shown first.
    protected static ?int $sort = 1;

    protected function getHeading(): ?string
    {
        return __('Big Event RSVP');
    }

    protected function invitations(): Builder
    {
        return Invitation::query()->whereNull('meeting_id');
    }
}
