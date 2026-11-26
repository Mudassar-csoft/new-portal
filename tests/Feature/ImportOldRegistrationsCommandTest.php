<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportOldRegistrationsCommandTest extends TestCase
{
    use RefreshDatabase;

    private string $dumpPath;

    protected function setUp(): void
    {
        parent::setUp();

        $path = tempnam(sys_get_temp_dir(), 'old-registrations-');
        $this->assertNotFalse($path);
        $this->dumpPath = $path;

        file_put_contents($this->dumpPath, <<<'SQL'
INSERT INTO `registrations` (`id`, `name`, `user_id`, `registration_number`, `primary_contact`, `guardian_name`, `guardian_contact`, `cnic`, `email`, `address`, `dob`, `gender`, `education`, `remarks`, `created_at`, `updated_at`, `campus_id`, `lead_id`, `status`) VALUES
(3133, 'Alishba Ubaid', 77, 'CIFSD06-1224-01', '03035921117', 'M Ubaid', 'NA', '9040301941857', 'nadiasheikh00@gmail.com', 'P 528 D Naumat colony no 1 FSD', '2007-10-06', 'Female', 'NA', 'C4 admission', '2024-12-13 07:23:04', '2025-01-01 10:35:06', 20, 9601, 'Enrolled');
SQL);
    }

    protected function tearDown(): void
    {
        @unlink($this->dumpPath);

        parent::tearDown();
    }

    public function test_it_archives_old_registration_rows_from_a_sql_export(): void
    {
        $this->artisan('legacy:import-old-registrations', ['--file' => $this->dumpPath])
            ->expectsOutputToContain('Archived 1 old registration row(s). Current archive count: 1')
            ->assertSuccessful();

        $this->assertDatabaseHas('old_registrations', [
            'id' => 3133,
            'name' => 'Alishba Ubaid',
            'user_id' => 77,
            'registration_number' => 'CIFSD06-1224-01',
            'primary_contact' => '03035921117',
            'guardian_name' => 'M Ubaid',
            'guardian_contact' => 'NA',
            'cnic' => '9040301941857',
            'email' => 'nadiasheikh00@gmail.com',
            'address' => 'P 528 D Naumat colony no 1 FSD',
            'dob' => '2007-10-06',
            'gender' => 'Female',
            'education' => 'NA',
            'remarks' => 'C4 admission',
            'campus_id' => 20,
            'lead_id' => 9601,
            'status' => 'Enrolled',
            'created_at' => '2024-12-13 07:23:04',
            'updated_at' => '2025-01-01 10:35:06',
        ]);
    }

    public function test_it_imports_the_bundled_old_registration_export(): void
    {
        $this->artisan('legacy:import-old-registrations')
            ->expectsOutputToContain('Archived 71 old registration row(s). Current archive count: 71')
            ->assertSuccessful();

        $this->assertDatabaseCount('old_registrations', 71);
        $this->assertDatabaseHas('old_registrations', [
            'id' => 3204,
            'registration_number' => 'CIFSD06-1224-71',
        ]);
    }
}
