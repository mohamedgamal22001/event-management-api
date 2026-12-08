<?php

namespace Tests\Unit;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendeeModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_attendee_can_be_created_through_mass_assignment(): void
    {
        $event = Event::factory()->create();
        $user = User::factory()->create();

        $attendee = Attendee::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('attendees', [
            'id' => $attendee->id,
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_an_attendee_can_be_created_through_the_event_relation(): void
    {
        $event = Event::factory()->create();
        $user = User::factory()->create();

        $attendee = $event->attendees()->create(['user_id' => $user->id]);

        $this->assertSame($event->id, $attendee->event_id);
        $this->assertSame($user->id, $attendee->user_id);
    }
}
