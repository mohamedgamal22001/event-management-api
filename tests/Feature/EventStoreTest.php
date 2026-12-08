<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EventStoreTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Cairo Tech Summit 2027',
            'description' => 'Two days of talks on backend engineering and APIs.',
            'start_time' => '2027-03-18 09:00:00',
            'end_time' => '2027-03-19 18:00:00',
        ], $overrides);
    }

    public function test_guests_cannot_create_an_event(): void
    {
        $this->postJson('/api/events', $this->payload())
            ->assertUnauthorized();

        $this->assertDatabaseCount('events', 0);
    }

    public function test_a_user_can_create_an_event_with_a_real_sanctum_token(): void
    {
        $user = User::factory()->create();

        $token = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->json('token');

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/events', $this->payload());

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Cairo Tech Summit 2027')
            ->assertJsonPath('data.start_time', '2027-03-18 09:00:00')
            ->assertJsonPath('data.end_time', '2027-03-19 18:00:00');

        $this->assertDatabaseHas('events', [
            'name' => 'Cairo Tech Summit 2027',
            'user_id' => $user->id,
        ]);
    }

    public function test_the_creating_user_owns_the_event_even_if_a_user_id_is_sent(): void
    {
        $author = User::factory()->create();
        $someoneElse = User::factory()->create();

        Sanctum::actingAs($author);

        $this->postJson('/api/events', $this->payload(['user_id' => $someoneElse->id]))
            ->assertCreated();

        $this->assertDatabaseHas('events', [
            'name' => 'Cairo Tech Summit 2027',
            'user_id' => $author->id,
        ]);
        $this->assertDatabaseMissing('events', ['user_id' => $someoneElse->id]);
    }

    public function test_description_is_optional(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/events', $this->payload(['description' => null]))
            ->assertCreated()
            ->assertJsonPath('data.description', null);
    }

    public function test_name_start_time_and_end_time_are_required(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/events', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'start_time', 'end_time']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_end_time_must_not_be_before_start_time(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/events', $this->payload([
            'start_time' => '2027-03-19 18:00:00',
            'end_time' => '2027-03-18 09:00:00',
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('end_time');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_name_longer_than_255_characters_is_rejected(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/events', $this->payload(['name' => str_repeat('a', 256)]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_start_time_must_be_a_valid_date(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/events', $this->payload(['start_time' => 'not-a-date']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('start_time');
    }
}
