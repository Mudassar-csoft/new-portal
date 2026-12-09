<?php

namespace Tests\Feature;

use App\Models\Campus;
use App\Models\Lead;
use App\Models\LeadFollowup;
use App\Models\Program;
use App\Models\User;
use App\Models\User\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LeadRegisteredFollowupTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_training_lead_still_shows_open_followup_form_with_only_forward_stages(): void
    {
        $admin = $this->createAdminUser();
        $campus = $this->createCampus('Alpha Campus', 'ALP');
        $program = $this->createProgram('TRN301');
        $lead = $this->createTrainingLead($campus, $program, [
            'name' => 'Registered Lead',
            'phone' => '03000000301',
            'status' => 'registered',
        ]);

        LeadFollowup::create([
            'lead_id' => $lead->id,
            'campus_id' => $campus->id,
            'stage' => 'registered',
            'lead_status' => 'registered',
            'method' => 'call',
            'note' => 'Registered via form.',
        ]);

        $response = $this->actingAs($admin)->get(route('leads.show', $lead));

        $response->assertOk();
        $response->assertDontSee('No further follow-ups can be added.');
        $response->assertSee('Not Interested for Admission');
        $response->assertSee('id="followup-form-card"', false);
        // The progress bar still shows the full pipeline history, but the
        // follow-up stage dropdown itself must not offer earlier stages.
        $response->assertDontSee('<option value="contacted"', false);
        $response->assertDontSee('<option value="need_analysis"', false);
        $response->assertDontSee('<option value="branch_visited"', false);
        $response->assertDontSee('<option value="proposal_negotiation"', false);
        $response->assertSee('<option value="not_interested_admission"', false);
    }

    public function test_followup_remarks_render_as_eye_buttons_with_a_navigable_modal(): void
    {
        $admin = $this->createAdminUser();
        $campus = $this->createCampus('Remarks Campus', 'RMK');
        $program = $this->createProgram('TRN305');
        $lead = $this->createTrainingLead($campus, $program);

        LeadFollowup::query()->create([
            'lead_id' => $lead->id,
            'campus_id' => $campus->id,
            'stage' => 'contacted',
            'method' => 'call',
            'note' => 'First follow-up remark.',
        ]);

        LeadFollowup::query()->create([
            'lead_id' => $lead->id,
            'campus_id' => $campus->id,
            'stage' => 'need_analysis',
            'method' => 'whatsapp',
            'note' => 'Second follow-up remark.',
        ]);

        $response = $this->actingAs($admin)->get(route('leads.show', $lead));

        $response->assertOk()
            ->assertSee('class="followup-comment-trigger"', false)
            ->assertSee('data-followup-comment-index="0"', false)
            ->assertSee('data-followup-comment-index="1"', false)
            ->assertSee('id="lead-followup-comment-modal"', false)
            ->assertSee('id="followup-comment-previous"', false)
            ->assertSee('id="followup-comment-next"', false)
            ->assertSee('const followupComments =', false)
            ->assertDontSee('<td>First follow-up remark.</td>', false);
    }

    public function test_followup_created_at_is_displayed_in_pakistan_time(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-09 11:03:00', 'UTC'));

        try {
            $admin = $this->createAdminUser();
            $campus = $this->createCampus('Timezone Campus', 'TZC');
            $program = $this->createProgram('TRN-TZ');
            $lead = $this->createTrainingLead($campus, $program);

            LeadFollowup::query()->create([
                'lead_id' => $lead->id,
                'campus_id' => $campus->id,
                'stage' => 'contacted',
                'method' => 'call',
                'note' => 'Follow-up recorded at the correct local time.',
            ]);

            $this->actingAs($admin)
                ->get(route('leads.show', $lead))
                ->assertOk()
                ->assertSee('2026-12-09 16:03')
                ->assertSee('"createdAt":"2026-12-09 16:03"', false);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_reaffirming_registered_stage_keeps_followup_open_with_next_action_date(): void
    {
        $admin = $this->createAdminUser();
        $campus = $this->createCampus('Alpha Campus', 'ALP');
        $program = $this->createProgram('TRN306');
        $lead = $this->createTrainingLead($campus, $program, [
            'name' => 'Registered Lead Five',
            'phone' => '03000000306',
            'status' => 'registered',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('leads.show', $lead))
            ->post(route('leads.followups.store', $lead), [
                'method' => 'call',
                'note' => str_pad('Still deciding, will call back.', 150, '.'),
                'stage' => 'registered',
                'probability' => 80,
                'next_action_date' => now()->addDays(2)->format('Y-m-d\TH:i'),
            ]);

        $response->assertRedirect(route('leads.show', $lead));
        $response->assertSessionHas('status', 'Follow-up added.');

        $lead->refresh();
        $this->assertSame('registered', $lead->status);
        $this->assertNotNull(data_get($lead->details, 'next_followup_at'));

        $followup = LeadFollowup::query()->where('lead_id', $lead->id)->latest('id')->first();
        $this->assertSame('registered', $followup->stage);
        $this->assertNotNull($followup->next_action_date);

        // Still open for another follow-up afterward.
        $showResponse = $this->actingAs($admin)->get(route('leads.show', $lead));
        $showResponse->assertOk();
        $showResponse->assertDontSee('No further follow-ups can be added.');
    }

    public function test_followup_cannot_move_a_registered_lead_back_to_an_earlier_stage(): void
    {
        $admin = $this->createAdminUser();
        $campus = $this->createCampus('Alpha Campus', 'ALP');
        $program = $this->createProgram('TRN302');
        $lead = $this->createTrainingLead($campus, $program, [
            'name' => 'Registered Lead Two',
            'phone' => '03000000302',
            'status' => 'registered',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('leads.show', $lead))
            ->post(route('leads.followups.store', $lead), [
                'method' => 'call',
                'note' => str_pad('Trying to move backward.', 150, '.'),
                'stage' => 'contacted',
            ]);

        $response->assertSessionHasErrors('stage');

        $lead->refresh();
        $this->assertSame('registered', $lead->status);
    }

    public function test_followup_can_mark_registered_lead_as_not_interested_for_admission(): void
    {
        $admin = $this->createAdminUser();
        $campus = $this->createCampus('Alpha Campus', 'ALP');
        $program = $this->createProgram('TRN303');
        $lead = $this->createTrainingLead($campus, $program, [
            'name' => 'Registered Lead Three',
            'phone' => '03000000303',
            'status' => 'registered',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('leads.show', $lead))
            ->post(route('leads.followups.store', $lead), [
                'method' => 'call',
                'note' => str_pad('Decided against enrolling.', 150, '.'),
                'stage' => 'not_interested_admission',
            ]);

        $response->assertRedirect(route('leads.show', $lead));
        $response->assertSessionHas('status', 'Follow-up added.');

        $lead->refresh();
        $this->assertSame('not_interested_admission', $lead->status);
        $this->assertDatabaseHas('lead_followups', [
            'lead_id' => $lead->id,
            'stage' => 'not_interested_admission',
            'lead_status' => 'not_interested_admission',
            'note' => str_pad('Decided against enrolling.', 150, '.'),
        ]);

        // Once declined, the lead becomes closed for further follow-ups.
        $showResponse = $this->actingAs($admin)->get(route('leads.show', $lead));
        $showResponse->assertOk();
        $showResponse->assertSee('No further follow-ups can be added.');
    }

    public function test_not_interested_for_admission_quick_action_only_works_for_registered_leads(): void
    {
        $admin = $this->createAdminUser();
        $campus = $this->createCampus('Alpha Campus', 'ALP');
        $program = $this->createProgram('TRN304');
        $pendingLead = $this->createTrainingLead($campus, $program, [
            'name' => 'Pending Lead',
            'phone' => '03000000304',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->from(route('leads.show', $pendingLead))
            ->post(route('leads.not-interested-admission', $pendingLead))
            ->assertRedirect(route('leads.show', $pendingLead))
            ->assertSessionHas('error', 'This lead is not awaiting an admission decision.');

        $pendingLead->refresh();
        $this->assertSame('pending', $pendingLead->status);

        $registeredLead = $this->createTrainingLead($campus, $program, [
            'name' => 'Registered Lead Four',
            'phone' => '03000000305',
            'status' => 'registered',
        ]);

        $this->actingAs($admin)
            ->from(route('leads.show', $registeredLead))
            ->post(route('leads.not-interested-admission', $registeredLead))
            ->assertRedirect(route('leads.show', $registeredLead))
            ->assertSessionHas('status', 'Lead marked as not interested for admission.');

        $registeredLead->refresh();
        $this->assertSame('not_interested_admission', $registeredLead->status);
    }

    private function createCampus(string $name, string $code): Campus
    {
        return Campus::query()->create([
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'code' => $code,
        ]);
    }

    private function createProgram(string $code): Program
    {
        return Program::query()->create([
            'name' => 'Lead Registered Followup Programme ' . $code,
            'title' => 'Lead Registered Followup Programme ' . $code,
            'code' => $code,
            'program_type' => 'bootcamp',
            'fee' => 50000,
            'duration_weeks' => 12,
            'installments' => 3,
            'status' => 'active',
        ]);
    }

    private function createTrainingLead(Campus $campus, Program $program, array $overrides = []): Lead
    {
        return Lead::query()->create(array_merge([
            'campus_id' => $campus->id,
            'program_id' => $program->id,
            'type' => 'training',
            'name' => 'Training Lead',
            'email' => 'training.lead@example.test',
            'phone' => '03000000300',
            'city' => 'Lahore',
            'origin' => 'Referral',
            'marketing_source' => 'Referral',
            'status' => 'pending',
            'details' => [
                'country' => 'Pakistan',
                'area' => 'Johar Town',
                'probability' => 50,
                'gender' => 'male',
                'teaching_method' => 'campus',
            ],
        ], $overrides));
    }

    private function createAdminUser(): User
    {
        $user = User::factory()->create();
        $role = Role::query()->firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Admin',
                'is_system' => true,
            ]
        );

        $user->roles()->sync([
            $role->id => ['assigned_by' => $user->id],
        ]);

        return $user;
    }
}
