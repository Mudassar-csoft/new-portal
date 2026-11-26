<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BackfillLegacyRegistrationProfilesCommandTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $temporaryFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            @unlink($path);
        }

        parent::tearDown();
    }

    public function test_it_fills_only_missing_or_placeholder_registration_profile_fields_by_id(): void
    {
        $this->createPlaceholderRegistration(3133, [
            'guardian_name' => 'Already saved guardian',
        ]);

        $this->artisan('registrations:backfill-legacy-profiles', ['--file' => $this->legacyDump()])
            ->expectsOutputToContain('Legacy registration profile backfill complete.')
            ->assertSuccessful();

        $this->assertDatabaseHas('registrations', [
            'id' => 3133,
            'registration_number' => 'CIFSD06-1224-01',
            'student_name' => 'Alishba Ubaid',
            'phone' => '03035921117',
            'guardian_name' => 'Already saved guardian',
            'guardian_phone' => 'NA',
            'cnic' => '9040301941857',
            'email' => 'nadiasheikh00@gmail.com',
            'education' => 'NA',
            'date_of_birth' => '2007-10-06',
            'gender' => 'female',
            'address' => 'P 528 D Naumat colony no 1 FSD',
            'remarks' => 'C4 admission',
            'registered_at' => '2024-12-13 07:23:04',
        ]);
    }

    public function test_dry_run_reports_changes_without_modifying_a_registration(): void
    {
        $this->createPlaceholderRegistration(3133);

        $this->artisan('registrations:backfill-legacy-profiles', [
            '--file' => $this->legacyDump(),
            '--dry-run' => true,
        ])
            ->expectsOutputToContain('Dry run complete. No registrations were changed.')
            ->assertSuccessful();

        $this->assertDatabaseHas('registrations', [
            'id' => 3133,
            'registration_number' => 'LEGACY-REG-3133',
            'student_name' => 'Legacy Registration #3133',
            'phone' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createPlaceholderRegistration(int $id, array $overrides = []): void
    {
        DB::table('registrations')->insert(array_merge([
            'id' => $id,
            'lead_id' => null,
            'campus_id' => null,
            'program_id' => null,
            'registration_number' => 'LEGACY-REG-'.$id,
            'receipt_number' => 'LEGACY-REC-'.$id,
            'student_name' => 'Legacy Registration #'.$id,
            'phone' => null,
            'guardian_name' => null,
            'guardian_phone' => null,
            'cnic' => null,
            'passport_number' => null,
            'email' => null,
            'education' => null,
            'date_of_birth' => null,
            'gender' => null,
            'address' => null,
            'remarks' => 'Placeholder registration created because this registration id exists in legacy admissions.sql but not in legacy registrations.sql.',
            'personal_info_updated_by' => null,
            'personal_info_updated_at' => null,
            'fee' => 2000,
            'discount' => 0,
            'net_payable' => 2000,
            'status' => 'registered',
            'registered_at' => null,
            'created_at' => '2024-12-13 07:23:04',
            'updated_at' => '2024-12-13 07:23:04',
        ], $overrides));
    }

    private function legacyDump(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'legacy-registrations-');
        $this->assertNotFalse($path);
        $this->temporaryFiles[] = $path;

        file_put_contents($path, <<<'SQL'
INSERT INTO `registrations` (`id`, `name`, `user_id`, `registration_number`,
`primary_contact`, `guardian_name`, `guardian_contact`, `cnic`, `email`, `address`,
`dob`, `gender`, `education`, `remarks`, `created_at`, `updated_at`, `campus_id`, `lead_id`, `status`) VALUES
(3133, 'Alishba Ubaid', 77, 'CIFSD06-1224-01', '03035921117', 'M Ubaid', 'NA', '9040301941857',
'nadiasheikh00@gmail.com', 'P 528 D Naumat colony no 1 FSD', '2007-10-06', 'Female', 'NA', 'C4 admission', '2024-12-13 07:23:04', '2025-01-01 10:35:06', 20, 9601, 'Enrolled'),
(3134, 'Missing Live Student', 77, 'CIFSD06-1224-02', '03000000000', 'Guardian', '03000000001', '3310000000000', 'missing@example.test', 'Address', '2000-01-01', 'Male', 'BS', 'Not live', '2024-12-13 08:00:00', '2024-12-13 08:00:00', 20, 9602, 'Enrolled');
SQL);

        return $path;
    }
}
