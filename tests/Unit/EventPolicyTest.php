<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\User;
use App\Policies\EventPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_may_update_and_delete_their_event(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->for($owner)->create();

        $policy = new EventPolicy;

        $this->assertTrue($policy->update($owner, $event));
        $this->assertTrue($policy->delete($owner, $event));
    }

    public function test_another_user_may_not_update_or_delete_the_event(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $event = Event::factory()->for($owner)->create();

        $policy = new EventPolicy;

        $this->assertFalse($policy->update($other, $event));
        $this->assertFalse($policy->delete($other, $event));
    }

    public function test_anyone_may_view_and_create_events(): void
    {
        $event = Event::factory()->create();

        $policy = new EventPolicy;

        $this->assertTrue($policy->viewAny(null));
        $this->assertTrue($policy->view(null, $event));
        $this->assertTrue($policy->create(User::factory()->create()));
    }
}
