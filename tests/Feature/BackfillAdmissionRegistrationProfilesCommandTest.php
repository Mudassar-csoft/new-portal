<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BackfillAdmissionRegistrationProfilesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_fills_missing_admission_profile_fields_from_its_registration(): void
    {
        $this->createRegistration();
        $this->createAdmission([
            'guardian_name' => 'Already saved guardian',
        ]);

        $this->artisan('admissions:backfill-registration-profiles')
            ->expectsOutputToContain('Admission profile backfill complete.')
            ->assertSuccessful();

        $this->assertDatabaseHas('admissions', [
            'id' => 5001,
            'registration_id' => 3133,
            'student_name' => 'Alishba Ubaid',
            'phone' => '03035921117',
            'guardian_name' => 'Already saved guardian',
            'guardian_phone' => 'NA',
            'cnic' => '9040301941857',
            'email' => 'nadiasheikh00@gmail.com',
            'education' => 'NA',
            'date_of_birth' => '2007-10-06',
            'gender' => 'female',
            'postal_address' => 'P 528 D Naumat colony no 1 FSD',
            'registration_number' => 'CIFSD06-1224-01',
            'receipt_number' => 'CIFSD06-1224-000001',
            'remarks' => 'C4 admission',
        ]);
    }

    public function test_dry_run_does_not_change_admission_profile_fields(): void
    {
        $this->createRegistration();
        $this->createAdmission();

        $this->artisan('admissions:backfill-registration-profiles', ['--dry-run' => true])
            ->expectsOutputToContain('Dry run complete. No admissions were changed.')
            ->assertSuccessful();

        $this->assertDatabaseHas('admissions', [
            'id' => 5001,
            'student_name' => 'Legacy Registration #3133',
            'registration_number' => 'LEGACY-REG-3133',
            'phone' => null,
        ]);
    }

    private function createRegistration(): void
    {
        DB::table('registrations')->insert([
            'id' => 3133,
            'lead_id' => null,
            'campus_id' => null,
            'program_id' => null,
            'registration_number' => 'CIFSD06-1224-01',
            'receipt_number' => 'CIFSD06-1224-000001',
            'student_name' => 'Alishba Ubaid',
            'phone' => '03035921117',
            'guardian_name' => 'M Ubaid',
            'guardian_phone' => 'NA',
            'cnic' => '9040301941857',
            'passport_number' => null,
            'email' => 'nadiasheikh00@gmail.com',
            'education' => 'NA',
            'date_of_birth' => '2007-10-06',
            'gender' => 'female',
            'address' => 'P 528 D Naumat colony no 1 FSD',
            'remarks' => 'C4 admission',
            'personal_info_updated_by' => null,
            'personal_info_updated_at' => null,
            'fee' => 2000,
            'discount' => 0,
            'net_payable' => 2000,
            'status' => 'registered',
            'registered_at' => '2024-12-13 07:23:04',
            'created_at' => '2024-12-13 07:23:04',
            'updated_at' => '2024-12-13 07:23:04',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createAdmission(array $overrides = []): void
    {
        DB::table('admissions')->insert(array_merge([
            'id' => 5001,
            'registration_id' => 3133,
            'campus_id' => null,
            'program_id' => null,
            'batch_id' => null,
            'student_name' => 'Legacy Registration #3133',
            'phone' => null,
            'guardian_name' => null,
            'guardian_phone' => null,
            'cnic' => null,
            'passport_number' => null,
            'date_of_birth' => null,
            'email' => null,
            'gender' => null,
            'education' => null,
            'country' => null,
            'city' => null,
            'area' => null,
            'postal_address' => null,
            'registration_number' => 'LEGACY-REG-3133',
            'roll_number' => 'LEGACY-ADM-5001',
            'admission_date' => '2024-12-13',
            'fee_package' => 2000,
            'discount_amount' => 0,
            'discount_percent' => 0,
            'discounted_fee' => 2000,
            'fee_type' => 'full',
            'student_status' => 'enrolled',
            'approval_status' => 'approved',
            'status_updated_at' => '2024-12-13 07:23:04',
            'remarks' => 'Placeholder admission created because this legacy admission id exists in fee_collections.sql but not in admissions.sql.',
            'receipt_number' => null,
            'created_at' => '2024-12-13 07:23:04',
            'updated_at' => '2024-12-13 07:23:04',
        ], $overrides));
    }
}
