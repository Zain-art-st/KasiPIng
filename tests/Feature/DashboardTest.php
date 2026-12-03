<?php

namespace Tests\Feature;

use App\Filament\Widgets\BigEventStats;
use App\Filament\Widgets\MeetingStats;
use App\Models\Invitation;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.allowed_emails' => 'admin@example.com']);
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']));
    }

    private function guests(array $statuses, ?Meeting $meeting = null): void
    {
        foreach ($statuses as $i => $status) {
            Invitation::create(['meeting_id' => $meeting?->id, 'vip_name' => 'Guest '.$i, 'attendance_status' => $status]);
        }
    }

    private function meeting(array $attrs = []): Meeting
    {
        return Meeting::create($attrs + ['title' => 'Meeting', 'starts_at' => now()->addDay()]);
    }

    private function numbers(string $widget): array
    {
        $instance = Livewire::test($widget)->instance();
        $stats = (new \ReflectionMethod($instance, 'getStats'))->invoke($instance);

        return array_map(fn ($stat) => (int) $stat->getValue(), $stats);
    }

    public function test_big_event_is_above_meetings_and_nothing_else_is_shown(): void
    {
        $html = $this->get('/admin')->assertOk()->getContent();
        $main = substr($html, strpos($html, '<main'));

        $this->assertLessThan(strpos($main, 'upcoming meetings'), strpos($main, 'Big Event RSVP'));
        $this->assertStringNotContainsString('fi-account-widget', $main);
        $this->assertStringNotContainsString('fi-filament-info-widget', $main);
    }

    public function test_each_division_counts_only_its_own_guests(): void
    {
        $this->guests(['attending', 'attending', 'not_attending', 'pending']);
        $this->guests(['attending', 'representative_attending', 'pending'], $this->meeting());
        $this->guests(['pending'], $this->meeting(['starts_at' => now()->startOfDay()]));

        $this->assertSame([4, 2, 0, 1, 1], $this->numbers(BigEventStats::class));
        $this->assertSame([4, 1, 1, 0, 2], $this->numbers(MeetingStats::class));
    }

    public function test_past_and_cancelled_meetings_are_not_counted(): void
    {
        $this->guests(['attending'], $this->meeting(['starts_at' => now()->subDay()->startOfDay()]));
        $this->guests(['attending'], $this->meeting(['cancelled_at' => now()]));

        $this->assertSame([0, 0, 0, 0, 0], $this->numbers(MeetingStats::class));
    }
}
