<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\LazyCollection;

class BackfillAdmissionRegistrationProfiles extends Command
{
    /**
     * Registration column => admission column.
     *
     * @var array<string, string>
     */
    private const PROFILE_FIELDS = [
        'student_name' => 'student_name',
        'phone' => 'phone',
        'guardian_name' => 'guardian_name',
        'guardian_phone' => 'guardian_phone',
        'cnic' => 'cnic',
        'passport_number' => 'passport_number',
        'date_of_birth' => 'date_of_birth',
        'email' => 'email',
        'gender' => 'gender',
        'education' => 'education',
        'address' => 'postal_address',
        'registration_number' => 'registration_number',
        'receipt_number' => 'receipt_number',
        'campus_id' => 'campus_id',
        'remarks' => 'remarks',
    ];

    protected $signature = 'admissions:backfill-registration-profiles
                            {--dry-run : Show the admission fields that would change without writing to the database}';

    protected $description = 'Fill missing admission profile fields from each linked registration without overwriting existing admission data.';

    public function handle(): int
    {
        if (! Schema::hasTable('registrations') || ! Schema::hasTable('admissions')) {
            $this->error('The registrations and admissions tables must exist. Run php artisan migrate first.');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $summary = [
            'linked_admissions' => 0,
            'changed_admissions' => 0,
            'changed_fields' => 0,
        ];

        $run = function () use (&$summary, $dryRun): void {
            foreach ($this->admissionsWithRegistrations() as $admission) {
                $summary['linked_admissions']++;
                $changes = $this->buildChanges($admission);

                if ($changes === []) {
                    continue;
                }

                $summary['changed_admissions']++;
                $summary['changed_fields'] += count($changes);

                $this->line(sprintf(
                    'Admission #%d (registration #%d): %s%s',
                    $admission->id,
                    $admission->registration_id,
                    implode(', ', array_keys($changes)),
                    $dryRun ? ' (dry run)' : ''
                ));

                if (! $dryRun) {
                    DB::table('admissions')->where('id', $admission->id)->update($changes);
                }
            }
        };

        if ($dryRun) {
            $run();
        } else {
            DB::transaction($run);
        }

        $this->newLine();
        $this->info($dryRun ? 'Dry run complete. No admissions were changed.' : 'Admission profile backfill complete.');
        $this->line("Admissions linked to registrations: {$summary['linked_admissions']}");
        $this->line("Admissions changed: {$summary['changed_admissions']}");
        $this->line("Fields filled: {$summary['changed_fields']}");

        return self::SUCCESS;
    }

    /**
     * @return LazyCollection<int, object>
     */
    private function admissionsWithRegistrations(): LazyCollection
    {
        $columns = ['admissions.*'];

        foreach (array_keys(self::PROFILE_FIELDS) as $registrationColumn) {
            $columns[] = "registrations.{$registrationColumn} as source_{$registrationColumn}";
        }

        return DB::table('admissions')
            ->join('registrations', 'registrations.id', '=', 'admissions.registration_id')
            ->select($columns)
            ->orderBy('admissions.id')
            ->cursor();
    }

    /**
     * @return array<string, mixed>
     */
    private function buildChanges(object $admission): array
    {
        $changes = [];

        foreach (self::PROFILE_FIELDS as $registrationColumn => $admissionColumn) {
            $source = $admission->{'source_'.$registrationColumn};

            if (
                ! $this->hasUsableRegistrationValue($registrationColumn, $source, (int) $admission->registration_id)
                || ! $this->isMissingAdmissionValue($admissionColumn, $admission->{$admissionColumn}, (int) $admission->id, (int) $admission->registration_id)
            ) {
                continue;
            }

            $changes[$admissionColumn] = $source;
        }

        return $changes;
    }

    private function hasUsableRegistrationValue(string $column, mixed $value, int $registrationId): bool
    {
        if ($value === null || trim((string) $value) === '') {
            return false;
        }

        $value = trim((string) $value);

        return match ($column) {
            'student_name' => $value !== "Legacy Registration #{$registrationId}",
            'registration_number' => $value !== "LEGACY-REG-{$registrationId}",
            'remarks' => ! str_starts_with($value, 'Placeholder registration created because'),
            default => true,
        };
    }

    private function isMissingAdmissionValue(string $column, mixed $value, int $admissionId, int $registrationId): bool
    {
        if ($value === null || trim((string) $value) === '') {
            return true;
        }

        $value = trim((string) $value);

        return match ($column) {
            'student_name' => $value === "Legacy Admission #{$admissionId}"
                || $value === "Legacy Registration #{$registrationId}",
            'registration_number' => $value === "LEGACY-REG-{$registrationId}",
            'remarks' => str_starts_with($value, 'Placeholder admission created because'),
            default => false,
        };
    }
}
