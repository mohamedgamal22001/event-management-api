<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EventRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_creation_is_limited_to_sixty_requests_a_minute(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $payload = [
            'name' => 'Laravel Egypt Meetup #14',
            'description' => 'Monthly community night.',
            'start_time' => '2027-04-06 18:30:00',
            'end_time' => '2027-04-06 21:00:00',
        ];

        $this->postJson('/api/events', $payload)
            ->assertCreated()
            ->assertHeader('X-RateLimit-Limit', '60');

        for ($attempt = 1; $attempt < 60; $attempt++) {
            $this->postJson('/api/events', $payload)->assertCreated();
        }

        $this->assertDatabaseCount('events', 60);

        $this->postJson('/api/events', $payload)
            ->assertStatus(429);

        $this->assertDatabaseCount('events', 60);
    }
}
