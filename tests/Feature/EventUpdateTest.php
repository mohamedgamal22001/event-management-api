<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EventUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_can_update_their_event(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create(['name' => 'Original name']);

        Sanctum::actingAs($owner);

        $this->patchJson("/api/events/{$event->id}", [
            'name' => 'Renamed event',
            'end_time' => '2027-05-02 20:00:00',
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.name', 'Renamed event')
            ->assertJsonPath('data.end_time', '2027-05-02 20:00:00');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'Renamed event',
            'end_time' => '2027-05-02 20:00:00',
        ]);
    }

    public function test_a_partial_update_leaves_the_other_fields_alone(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create([
            'name' => 'Original name',
            'start_time' => '2027-01-10 09:00:00',
            'end_time' => '2027-01-10 17:00:00',
        ]);

        Sanctum::actingAs($owner);

        $this->patchJson("/api/events/{$event->id}", ['description' => 'Updated description'])
            ->assertOk();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'Original name',
            'description' => 'Updated description',
            'start_time' => '2027-01-10 09:00:00',
            'end_time' => '2027-01-10 17:00:00',
        ]);
    }

    public function test_put_updates_the_event_as_well(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create(['name' => 'Original name']);

        Sanctum::actingAs($owner);

        $this->putJson("/api/events/{$event->id}", ['name' => 'Renamed with put'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Renamed with put');
    }

    public function test_a_user_cannot_update_someone_elses_event(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $event = Event::factory()->for($owner)->create(['name' => 'Original name']);

        Sanctum::actingAs($intruder);

        $this->patchJson("/api/events/{$event->id}", ['name' => 'Hijacked'])
            ->assertForbidden();

        $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => 'Original name']);
    }

    public function test_guests_cannot_update_an_event(): void
    {
        $event = Event::factory()->create(['name' => 'Original name']);

        $this->patchJson("/api/events/{$event->id}", ['name' => 'Hijacked'])
            ->assertUnauthorized();

        $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => 'Original name']);
    }

    public function test_updating_a_missing_event_returns_404(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson('/api/events/999999', ['name' => 'Nowhere'])
            ->assertNotFound();
    }

    public function test_an_update_is_still_validated(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create([
            'start_time' => '2027-01-10 09:00:00',
            'end_time' => '2027-01-10 17:00:00',
        ]);

        Sanctum::actingAs($owner);

        $this->patchJson("/api/events/{$event->id}", [
            'start_time' => '2027-01-10 09:00:00',
            'end_time' => '2027-01-09 17:00:00',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('end_time');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'end_time' => '2027-01-10 17:00:00',
        ]);
    }
}
