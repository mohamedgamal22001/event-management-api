<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_list_events_newest_first(): void
    {
        $owner = User::factory()->create();

        Event::factory()->for($owner)->create(['name' => 'Oldest', 'created_at' => now()->subDays(3)]);
        Event::factory()->for($owner)->create(['name' => 'Middle', 'created_at' => now()->subDays(2)]);
        Event::factory()->for($owner)->create(['name' => 'Newest', 'created_at' => now()->subDay()]);

        $response = $this->getJson('/api/events');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'description', 'start_time', 'end_time']],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'per_page', 'total'],
            ]);

        $this->assertSame(
            ['Newest', 'Middle', 'Oldest'],
            array_column($response->json('data'), 'name')
        );
    }

    public function test_events_are_paginated_fifteen_per_page(): void
    {
        Event::factory()->count(16)->create();

        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonCount(15, 'data')
            ->assertJsonPath('meta.total', 16)
            ->assertJsonPath('meta.current_page', 1);

        $this->getJson('/api/events?page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.current_page', 2);
    }

    public function test_relations_are_not_loaded_unless_requested(): void
    {
        $event = Event::factory()->create();
        Attendee::forceCreate([
            'event_id' => $event->id,
            'user_id' => User::factory()->create()->id,
        ]);

        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonMissingPath('data.0.user')
            ->assertJsonMissingPath('data.0.attendees');
    }

    public function test_user_and_attendees_relations_can_be_included(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create();
        Attendee::forceCreate(['event_id' => $event->id, 'user_id' => User::factory()->create()->id]);
        Attendee::forceCreate(['event_id' => $event->id, 'user_id' => User::factory()->create()->id]);

        $response = $this->getJson('/api/events?include=user,attendees');

        $response->assertOk()
            ->assertJsonPath('data.0.id', $event->id)
            ->assertJsonPath('data.0.user.id', $owner->id)
            ->assertJsonPath('data.0.user.email', $owner->email)
            ->assertJsonCount(2, 'data.0.attendees')
            ->assertJsonPath('data.0.attendees.0.event_id', $event->id);
    }

    public function test_an_unknown_include_value_is_ignored(): void
    {
        Event::factory()->create();

        $this->getJson('/api/events?include=not-a-relation')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonMissingPath('data.0.not-a-relation');
    }
}
