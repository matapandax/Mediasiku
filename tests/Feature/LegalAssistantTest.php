<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LegalAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_get_sources_and_unanswered_questions_offer_mediation(): void
    {
        Http::preventStrayRequests();
        $this->postJson('/legal-assistant', ['message' => 'Apa itu mediasi?'])->assertOk()
            ->assertJsonPath('type', 'legal')->assertJsonPath('needs_mediation', false)->assertJsonPath('mediation_url', null);
        $this->postJson('/legal-assistant', ['message' => 'Bagaimana pembagian harta pusako tinggi?'])->assertOk()
            ->assertJsonPath('needs_mediation', true)->assertJsonPath('mediation_url', route('cases.create'));
        $this->assertDatabaseCount('mediation_cases', 0);
        Http::assertNothingSent();
    }

    public function test_question_validation_and_rate_limit(): void
    {
        foreach (['', str_repeat('a', 2001), ['mediasi']] as $message) {
            $this->postJson('/legal-assistant', ['message' => $message])->assertUnprocessable()->assertJsonValidationErrors('message');
        }
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.66']);
        for ($i = 0; $i < 30; $i++) {
            $this->postJson('/legal-assistant', ['message' => 'halo'])->assertOk();
        }
        $this->postJson('/legal-assistant', ['message' => 'halo'])->assertTooManyRequests();
    }

    public function test_applicant_has_a_direct_case_form_without_intake_routes(): void
    {
        $user = User::create(['name' => 'Pemohon', 'email' => 'direct@example.com', 'password' => 'password', 'role' => 'applicant']);
        $this->actingAs($user)->get('/cases/create')->assertOk()->assertSee('name="title"', false)
            ->assertSee('name="documents[]"', false)->assertDontSee('name="review_id"', false)->assertDontSee('id="question"', false);
        $this->post('/cases/reference-check')->assertStatus(405);
        $this->post('/cases/continue')->assertStatus(405);
    }
}
