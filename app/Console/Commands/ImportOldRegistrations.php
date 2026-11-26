<?php

namespace App\Console\Commands;

use App\Support\LegacySqlInsertReader;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class ImportOldRegistrations extends Command
{
    protected $signature = 'legacy:import-old-registrations
                            {--file= : Full path to the old registrations SQL export}
                            {--chunk=500 : Number of records written per batch}';

    protected $description = 'Archive old registrations from a SQL export into the old_registrations table.';

    public function handle(): int
    {
        if (! Schema::hasTable('old_registrations')) {
            $this->error('The old_registrations table does not exist. Run php artisan migrate first.');

            return self::FAILURE;
        }

        $path = $this->resolveSourcePath();
        $chunkSize = max(1, (int) $this->option('chunk'));
        $processed = 0;
        $buffer = [];

        DB::transaction(function () use ($path, $chunkSize, &$processed, &$buffer): void {
            foreach (LegacySqlInsertReader::iterateTableRows($path, 'registrations') as $row) {
                $buffer[] = $this->normalizeLegacyRow($row);
                $processed++;

                if (count($buffer) >= $chunkSize) {
                    $this->flushRows($buffer);
                    $buffer = [];
                }
            }

            if ($buffer !== []) {
                $this->flushRows($buffer);
            }
        });

        if ($processed === 0) {
            throw new RuntimeException("No INSERT statements for table `registrations` were found in {$path}.");
        }

        $this->info(sprintf(
            'Archived %d old registration row(s). Current archive count: %d',
            $processed,
            (int) DB::table('old_registrations')->count()
        ));

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function normalizeLegacyRow(array $row): array
    {
        $id = $this->positiveInt($row['id'] ?? null);

        if ($id === null) {
            throw new RuntimeException('The old registrations export contains a row without a valid id.');
        }

        return [
            'id' => $id,
            'name' => $this->nullableText($row['name'] ?? null),
            'user_id' => $this->positiveInt($row['user_id'] ?? null),
            'registration_number' => $this->nullableText($row['registration_number'] ?? null),
            'primary_contact' => $this->nullableText($row['primary_contact'] ?? null),
            'guardian_name' => $this->nullableText($row['guardian_name'] ?? null),
            'guardian_contact' => $this->nullableText($row['guardian_contact'] ?? null),
            'cnic' => $this->nullableText($row['cnic'] ?? null),
            'email' => $this->nullableText($row['email'] ?? null),
            'address' => $this->nullableText($row['address'] ?? null),
            'dob' => $this->normalizeDate($row['dob'] ?? null),
            'gender' => $this->nullableText($row['gender'] ?? null),
            'education' => $this->nullableText($row['education'] ?? null),
            'remarks' => $this->nullableText($row['remarks'] ?? null),
            'campus_id' => $this->positiveInt($row['campus_id'] ?? null),
            'lead_id' => $this->positiveInt($row['lead_id'] ?? null),
            'status' => $this->nullableText($row['status'] ?? null),
            'created_at' => $this->normalizeDateTime($row['created_at'] ?? null),
            'updated_at' => $this->normalizeDateTime($row['updated_at'] ?? null),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function flushRows(array $rows): void
    {
        DB::table('old_registrations')->upsert(
            $rows,
            ['id'],
            [
                'name',
                'user_id',
                'registration_number',
                'primary_contact',
                'guardian_name',
                'guardian_contact',
                'cnic',
                'email',
                'address',
                'dob',
                'gender',
                'education',
                'remarks',
                'campus_id',
                'lead_id',
                'status',
                'created_at',
                'updated_at',
            ]
        );
    }

    private function resolveSourcePath(): string
    {
        $path = trim((string) $this->option('file'));

        if ($path === '') {
            $bundledPath = database_path('seeders/data/legacy_registrations_2026_11_26_dump.sql');

            if (is_file($bundledPath) && is_readable($bundledPath)) {
                return $bundledPath;
            }

            throw new RuntimeException('Pass the old export explicitly: --file=/full/path/to/old-registrations.sql');
        }

        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("The old registrations SQL export cannot be read: {$path}");
        }

        return $path;
    }

    private function nullableText(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function positiveInt(mixed $value): ?int
    {
        $value = $this->nullableText($value);

        return $value !== null && ctype_digit($value) && (int) $value > 0 ? (int) $value : null;
    }

    private function normalizeDate(mixed $value): ?string
    {
        $value = $this->nullableText($value);

        if ($value === null || preg_match('/^0{4}-0{2}-0{2}/', $value) === 1) {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    private function normalizeDateTime(mixed $value): ?string
    {
        $value = $this->nullableText($value);

        if ($value === null || preg_match('/^0{4}-0{2}-0{2}/', $value) === 1) {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Throwable) {
            return null;
        }
    }
}
