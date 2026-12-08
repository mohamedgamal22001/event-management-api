<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EventDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_can_delete_their_event(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create();

        Sanctum::actingAs($owner);

        $this->deleteJson("/api/events/{$event->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_a_user_cannot_delete_someone_elses_event(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $event = Event::factory()->for($owner)->create();

        Sanctum::actingAs($intruder);

        $this->deleteJson("/api/events/{$event->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }

    public function test_guests_cannot_delete_an_event(): void
    {
        $event = Event::factory()->create();

        $this->deleteJson("/api/events/{$event->id}")
            ->assertUnauthorized();

        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }
}
