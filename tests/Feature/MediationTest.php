<?php

namespace Tests\Feature;

use App\Models\MediationCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediationTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'applicant'): User
    {
        return User::create(['name' => 'Test User', 'email' => uniqid().'@example.com', 'password' => 'password', 'role' => $role]);
    }

    private function caseFor(User $applicant, array $attributes = []): MediationCase
    {
        return MediationCase::create(array_merge([
            'applicant_id' => $applicant->id,
            'title' => 'Supplier contract dispute',
            'description' => 'The supplier did not deliver the agreed goods.',
            'category' => 'Contract Disputes',
            'urgency' => 'normal',
            'status' => 'pending',
        ], $attributes));
    }

    public function test_public_pages_render_in_blade_without_react(): void
    {
        foreach (['/', '/about', '/services', '/help', '/login', '/register'] as $path) {
            $this->get($path)->assertOk()->assertSee('css/app.css')->assertDontSee('src/main.tsx');
        }
        $this->get('/missing-page')->assertNotFound();
    }

    public function test_language_selection_persists(): void
    {
        $this->get('/')->assertSee('Beranda');
        $this->post('/language', ['locale' => 'en'])->assertRedirect()->assertSessionHas('locale', 'en');
        $this->get('/')->assertSee('Resolve disputes with confidence');
        $this->post('/language', ['locale' => 'xx'])->assertSessionHasErrors('locale');
    }

    public function test_registration_hashes_password_and_prevents_role_escalation(): void
    {
        $this->post('/register', ['name' => 'New Applicant', 'email' => 'new@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'admin'])
            ->assertRedirect(route('dashboard'));
        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertSame('applicant', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
        $this->post('/register', ['name' => 'Duplicate', 'email' => 'new@example.com', 'password' => 'short', 'password_confirmation' => 'different'])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_requires_valid_password_and_restores_session(): void
    {
        $user = $this->user();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertOk()->assertSee($user->name);
        $this->assertAuthenticatedAs($user);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['/dashboard', '/cases/create', '/admin/users'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_submission_saves_case_and_private_document(): void
    {
        Storage::fake('local');
        $applicant = $this->user();
        $other = $this->user();
        $this->actingAs($applicant)->get('/cases/create')->assertOk();
        $this->post('/cases', [
            'title' => 'Private case', 'description' => 'My supplier dispute', 'category' => 'Contract Disputes', 'urgency' => 'high',
            'preferred_date' => now()->addDay()->toDateString(),
            'applicant_id' => $other->id, 'status' => 'completed',
            'documents' => [UploadedFile::fake()->createWithContent('contract.txt', 'Private evidence')],
        ])->assertRedirect();
        $case = MediationCase::firstOrFail();
        $this->assertSame($applicant->id, $case->applicant_id);
        $this->assertSame('pending', $case->status);
        $document = $case->documents()->firstOrFail();
        Storage::disk('local')->assertExists($document->path);
        $this->get('/cases/'.$case->id)->assertOk()->assertSee('contract.txt');
        $this->get('/documents/'.$document->id)->assertDownload('contract.txt');
        $this->actingAs($other)->get('/documents/'.$document->id)->assertForbidden();
        $this->get('/cases/'.$case->id)->assertForbidden();
        $this->get('/dashboard')->assertDontSee('Private case');
    }

    public function test_invalid_submission_does_not_create_a_case(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user());
        $this->post('/cases', [
            'title' => '', 'description' => 'Details', 'category' => 'invalid', 'urgency' => 'invalid', 'preferred_date' => '2020-01-01',
            'documents' => [UploadedFile::fake()->create('script.php', 2, 'text/x-php')],
        ])->assertSessionHasErrors(['title', 'category', 'urgency', 'preferred_date', 'documents.0']);
        $this->assertDatabaseCount('mediation_cases', 0);
    }

    public function test_admin_can_assign_and_mediator_can_update_only_assigned_cases(): void
    {
        $applicant = $this->user();
        $mediator = $this->user('mediator');
        $otherMediator = $this->user('mediator');
        $admin = $this->user('admin');
        $case = $this->caseFor($applicant);
        $this->actingAs($admin)->get('/cases/'.$case->id)->assertOk()->assertSee($mediator->name);
        $this->patch('/cases/'.$case->id, ['status' => 'assigned', 'mediator_id' => $applicant->id])->assertSessionHasErrors('mediator_id');
        $this->patch('/cases/'.$case->id, ['status' => 'assigned', 'mediator_id' => $mediator->id])->assertSessionHasNoErrors()->assertRedirect();
        $this->actingAs($otherMediator)->get('/cases/'.$case->id)->assertForbidden();
        $this->patch('/cases/'.$case->id, ['status' => 'completed'])->assertForbidden();
        $this->actingAs($mediator)->get('/dashboard')->assertOk()->assertSee($case->title);
        $this->get('/cases/'.$case->id)->assertOk();
        $this->patch('/cases/'.$case->id, ['status' => 'in_progress', 'mediator_id' => $otherMediator->id, 'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i')])->assertSessionHasNoErrors();
        $this->assertSame($mediator->id, $case->fresh()->mediator_id);
        $this->assertSame('in_progress', $case->fresh()->status);
        $this->actingAs($applicant)->patch('/cases/'.$case->id, ['status' => 'completed'])->assertForbidden();
    }

    public function test_user_management_is_admin_only(): void
    {
        $applicant = $this->user();
        $admin = $this->user('admin');
        $this->actingAs($applicant)->get('/admin/users')->assertForbidden();
        $this->patch('/admin/users/'.$applicant->id, ['role' => 'admin'])->assertForbidden();
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($applicant->email);
        $this->patch('/admin/users/'.$applicant->id, ['role' => 'mediator'])->assertSessionHasNoErrors();
        $this->assertSame('mediator', $applicant->fresh()->role);
        $this->patch('/admin/users/'.$admin->id, ['role' => 'applicant'])->assertSessionHasErrors('role');
        $this->actingAs($applicant->fresh())->get('/cases/create')->assertForbidden();
    }

    public function test_cases_cannot_start_without_a_mediator(): void
    {
        $case = $this->caseFor($this->user());
        $this->actingAs($this->user('admin'))->patch('/cases/'.$case->id, ['status' => 'in_progress'])->assertSessionHasErrors('mediator_id');
        $this->assertSame('pending', $case->fresh()->status);
    }

    public function test_admin_cannot_remove_mediator_from_an_active_case(): void
    {
        $mediator = $this->user('mediator');
        $case = $this->caseFor($this->user(), ['status' => 'in_progress', 'mediator_id' => $mediator->id]);
        $this->actingAs($this->user('admin'))->patch('/cases/'.$case->id, ['status' => 'in_progress', 'mediator_id' => ''])
            ->assertSessionHasErrors('mediator_id');
        $this->assertSame($mediator->id, $case->fresh()->mediator_id);
    }

    public function test_dashboard_pagination_keeps_cases_accessible(): void
    {
        $user = $this->user();
        foreach (range(1, 11) as $number) {
            $this->caseFor($user, ['title' => 'Dispute '.$number]);
        }
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('page=2');
        $this->get('/dashboard?page=2')->assertOk()->assertSee('page=1');
    }

    public function test_mediator_can_complete_a_case_after_the_scheduled_session(): void
    {
        $mediator = $this->user('mediator');
        $scheduledAt = now()->subDay()->format('Y-m-d H:i');
        $case = $this->caseFor($this->user(), ['mediator_id' => $mediator->id, 'status' => 'in_progress', 'scheduled_at' => $scheduledAt]);
        $this->actingAs($mediator)->patch('/cases/'.$case->id, ['status' => 'completed', 'scheduled_at' => $scheduledAt])->assertSessionHasNoErrors();
        $this->assertSame('completed', $case->fresh()->status);
    }
}
