<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_show_a_single_event(): void
    {
        $event = Event::factory()->create(['name' => 'API Design Deep Dive']);

        $event->refresh();

        $this->getJson("/api/events/{$event->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.name', 'API Design Deep Dive')
            ->assertJsonPath('data.description', $event->description)
            ->assertJsonPath('data.start_time', $event->start_time)
            ->assertJsonPath('data.end_time', $event->end_time);
    }

    public function test_showing_a_missing_event_returns_404(): void
    {
        $this->getJson('/api/events/999999')
            ->assertNotFound();
    }

    public function test_show_can_include_user_and_attendees(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create();
        Attendee::forceCreate(['event_id' => $event->id, 'user_id' => User::factory()->create()->id]);

        $this->getJson("/api/events/{$event->id}?include=user,attendees")
            ->assertOk()
            ->assertJsonPath('data.user.id', $owner->id)
            ->assertJsonPath('data.user.name', $owner->name)
            ->assertJsonCount(1, 'data.attendees');
    }
}
