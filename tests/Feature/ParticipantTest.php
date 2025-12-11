<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Participant;
use App\Models\User;

class ParticipantTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_participants()
    {
        $user = User::factory()->create();
        Participant::factory()->create(['name' => 'Alice']);

        $response = $this->actingAs($user)->get(route('participants.index'));

        $response->assertStatus(200);
        $response->assertSee('Alice');
    }

    public function test_store_creates_participant()
    {
        $data = ['name' => 'Bob', 'contact_details' => 'b@example.com', 'address' => 'Street'];

    $user = User::factory()->create();
    $response = $this->actingAs($user)->post(route('participants.store'), $data);

        $response->assertRedirect(route('participants.index'));
        $this->assertDatabaseHas('participants', ['name' => 'Bob']);
    }

    public function test_update_edits_participant()
    {
    $user = User::factory()->create();
    $p = Participant::factory()->create(['name' => 'Carl']);

    $response = $this->actingAs($user)->put(route('participants.update', $p), ['name' => 'Carl X']);

        $response->assertRedirect(route('participants.index'));
        $this->assertDatabaseHas('participants', ['Participant_ID' => $p->Participant_ID, 'name' => 'Carl X']);
    }

    public function test_destroy_deletes_participant()
    {
    $user = User::factory()->create();
    $p = Participant::factory()->create();

    $response = $this->actingAs($user)->delete(route('participants.destroy', $p));

        $response->assertRedirect(route('participants.index'));
        $this->assertDatabaseMissing('participants', ['Participant_ID' => $p->Participant_ID]);
    }
}
