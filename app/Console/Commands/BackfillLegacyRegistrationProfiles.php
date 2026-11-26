<?php

namespace App\Console\Commands;

use Generator;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class BackfillLegacyRegistrationProfiles extends Command
{
    protected $signature = 'registrations:backfill-legacy-profiles
                            {--file= : Full path to the old registrations SQL export}
                            {--dry-run : Show the rows and fields that would change without writing to the database}';

    protected $description = 'Fill missing/placeholder registration profile data from an old registrations SQL export, matched strictly by registration ID.';

    /**
     * @var array<int, bool>
     */
    private array $existingLeadIds = [];

    /**
     * @var array<int, bool>
     */
    private array $existingCampusIds = [];

    public function handle(): int
    {
        if (! Schema::hasTable('registrations')) {
            $this->error('The registrations table does not exist. Run php artisan migrate first.');

            return self::FAILURE;
        }

        $path = $this->resolveSourcePath();
        $dryRun = (bool) $this->option('dry-run');
        $rows = [];

        foreach ($this->iterateRegistrationRows($path) as $row) {
            $id = $this->positiveInt($row['id'] ?? null);

            if ($id === null) {
                throw new RuntimeException('The old registrations export contains a row without a valid id.');
            }

            if (isset($rows[$id])) {
                throw new RuntimeException("The old registrations export contains duplicate id {$id}.");
            }

            $rows[$id] = $row;
        }

        if ($rows === []) {
            throw new RuntimeException("No INSERT statements for table `registrations` were found in {$path}.");
        }

        ksort($rows);

        /** @var array<string, int> $registrationNumberOwners */
        $registrationNumberOwners = DB::table('registrations')
            ->whereNotNull('registration_number')
            ->pluck('id', 'registration_number')
            ->mapWithKeys(fn (mixed $id, mixed $number): array => [(string) $number => (int) $id])
            ->all();

        $summary = [
            'source_rows' => count($rows),
            'matched_rows' => 0,
            'changed_rows' => 0,
            'changed_fields' => 0,
            'not_found' => 0,
            'registration_number_conflicts' => 0,
            'unresolved_leads' => 0,
            'unresolved_campuses' => 0,
        ];

        $run = function () use (&$summary, &$registrationNumberOwners, $rows, $dryRun): void {
            foreach ($rows as $id => $legacy) {
                $registration = DB::table('registrations')->where('id', $id)->first();

                if ($registration === null) {
                    $summary['not_found']++;
                    $this->warn("Registration #{$id} was not found in the live database; skipped.");

                    continue;
                }

                $summary['matched_rows']++;
                $changes = $this->buildChanges($registration, $legacy, $registrationNumberOwners, $summary);

                if ($changes === []) {
                    continue;
                }

                $summary['changed_rows']++;
                $summary['changed_fields'] += count($changes);

                $this->line(sprintf(
                    'Registration #%d: %s%s',
                    $id,
                    implode(', ', array_keys($changes)),
                    $dryRun ? ' (dry run)' : ''
                ));

                if (! $dryRun) {
                    DB::table('registrations')->where('id', $id)->update($changes);
                }
            }
        };

        if ($dryRun) {
            $run();
        } else {
            DB::transaction($run);
        }

        $this->newLine();
        $this->info($dryRun ? 'Dry run complete. No registrations were changed.' : 'Legacy registration profile backfill complete.');
        $this->line("Source rows: {$summary['source_rows']}");
        $this->line("Live registrations matched by id: {$summary['matched_rows']}");
        $this->line("Registrations changed: {$summary['changed_rows']}");
        $this->line("Fields filled: {$summary['changed_fields']}");
        $this->line("Live registration ids not found: {$summary['not_found']}");
        $this->line("Registration-number conflicts skipped: {$summary['registration_number_conflicts']}");
        $this->line("Legacy lead ids not present in live database: {$summary['unresolved_leads']}");
        $this->line("Legacy campus ids not present in live database: {$summary['unresolved_campuses']}");

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $legacy
     * @param  array<string, int>  $registrationNumberOwners
     * @param  array<string, int>  $summary
     * @return array<string, mixed>
     */
    private function buildChanges(object $registration, array $legacy, array &$registrationNumberOwners, array &$summary): array
    {
        $id = (int) $registration->id;
        $changes = [];

        $this->fillIfMissing($changes, $registration, 'student_name', $this->nullableText($legacy['name'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'phone', $this->nullableText($legacy['primary_contact'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'guardian_name', $this->nullableText($legacy['guardian_name'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'guardian_phone', $this->nullableText($legacy['guardian_contact'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'cnic', $this->nullableText($legacy['cnic'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'email', $this->nullableText($legacy['email'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'education', $this->nullableText($legacy['education'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'date_of_birth', $this->normalizeDate($legacy['dob'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'gender', $this->normalizeGender($legacy['gender'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'address', $this->nullableText($legacy['address'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'remarks', $this->nullableText($legacy['remarks'] ?? null), $id);
        $this->fillIfMissing($changes, $registration, 'registered_at', $this->normalizeDateTime($legacy['created_at'] ?? null), $id);

        $legacyRegistrationNumber = $this->nullableText($legacy['registration_number'] ?? null);

        if ($legacyRegistrationNumber !== null && $this->isMissingTargetValue('registration_number', $registration->registration_number ?? null, $id)) {
            $owner = $registrationNumberOwners[$legacyRegistrationNumber] ?? null;

            if ($owner === null || $owner === $id) {
                $changes['registration_number'] = $legacyRegistrationNumber;
                $registrationNumberOwners[$legacyRegistrationNumber] = $id;
            } else {
                $summary['registration_number_conflicts']++;
                $this->warn("Registration #{$id}: registration number {$legacyRegistrationNumber} belongs to registration #{$owner}; skipped.");
            }
        }

        if ($this->isMissingTargetValue('lead_id', $registration->lead_id ?? null, $id)) {
            $legacyLeadId = $this->positiveInt($legacy['lead_id'] ?? null);

            if ($legacyLeadId !== null) {
                if ($this->liveLeadExists($legacyLeadId)) {
                    $changes['lead_id'] = $legacyLeadId;
                } else {
                    $summary['unresolved_leads']++;
                }
            }
        }

        if ($this->isMissingTargetValue('campus_id', $registration->campus_id ?? null, $id)) {
            $legacyCampusId = $this->positiveInt($legacy['campus_id'] ?? null);

            if ($legacyCampusId !== null) {
                if ($this->liveCampusExists($legacyCampusId)) {
                    $changes['campus_id'] = $legacyCampusId;
                } else {
                    $summary['unresolved_campuses']++;
                }
            }
        }

        return $changes;
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function fillIfMissing(array &$changes, object $registration, string $column, mixed $value, int $id): void
    {
        if ($value === null || ! $this->isMissingTargetValue($column, $registration->{$column} ?? null, $id)) {
            return;
        }

        $changes[$column] = $value;
    }

    private function isMissingTargetValue(string $column, mixed $value, int $id): bool
    {
        if ($value === null || trim((string) $value) === '') {
            return true;
        }

        return match ($column) {
            'student_name' => trim((string) $value) === "Legacy Registration #{$id}",
            'registration_number' => trim((string) $value) === "LEGACY-REG-{$id}",
            'remarks' => str_starts_with(trim((string) $value), 'Placeholder registration created because'),
            default => false,
        };
    }

    private function liveLeadExists(int $id): bool
    {
        if (! array_key_exists($id, $this->existingLeadIds)) {
            $this->existingLeadIds[$id] = Schema::hasTable('leads')
                && DB::table('leads')->where('id', $id)->exists();
        }

        return $this->existingLeadIds[$id];
    }

    private function liveCampusExists(int $id): bool
    {
        if (! array_key_exists($id, $this->existingCampusIds)) {
            $this->existingCampusIds[$id] = Schema::hasTable('campuses')
                && DB::table('campuses')->where('id', $id)->exists();
        }

        return $this->existingCampusIds[$id];
    }

    private function resolveSourcePath(): string
    {
        $path = trim((string) $this->option('file'));

        if ($path === '') {
            throw new RuntimeException('Pass the old export explicitly: --file=/full/path/to/old-registrations.sql');
        }

        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("The old registrations SQL export cannot be read: {$path}");
        }

        return $path;
    }

    /**
     * @return Generator<int, array<string, mixed>>
     */
    private function iterateRegistrationRows(string $path): Generator
    {
        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException("Unable to read {$path}.");
        }

        $matches = [];
        $headersFound = preg_match_all(
            '/INSERT\s+INTO\s+`registrations`\s*\((.*?)\)\s*VALUES\s*/is',
            $contents,
            $matches,
            PREG_SET_ORDER | PREG_OFFSET_CAPTURE
        );

        if ($headersFound === false || $headersFound === 0) {
            return;
        }

        foreach ($matches as $match) {
            preg_match_all('/`([^`]+)`/', $match[1][0], $columnMatches);
            $columns = array_values($columnMatches[1] ?? []);

            if ($columns === []) {
                throw new RuntimeException("Unable to read INSERT columns from {$path}.");
            }

            $start = $match[0][1] + strlen($match[0][0]);

            yield from $this->iterateStatementRows($contents, $start, $columns, $path);
        }
    }

    /**
     * @param  list<string>  $columns
     * @return Generator<int, array<string, mixed>>
     */
    private function iterateStatementRows(string $contents, int $start, array $columns, string $path): Generator
    {
        $length = strlen($contents);
        $depth = 0;
        $tuple = '';
        $insideString = false;

        for ($index = $start; $index < $length; $index++) {
            $character = $contents[$index];

            if ($insideString) {
                $tuple .= $character;

                if ($character === '\\' && $index + 1 < $length) {
                    $tuple .= $contents[++$index];

                    continue;
                }

                if ($character === "'") {
                    if ($index + 1 < $length && $contents[$index + 1] === "'") {
                        $tuple .= $contents[++$index];

                        continue;
                    }

                    $insideString = false;
                }

                continue;
            }

            if ($depth === 0) {
                if ($character === ';') {
                    return;
                }

                if ($character === '(') {
                    $depth = 1;
                    $tuple = '';
                }

                continue;
            }

            if ($character === "'") {
                $insideString = true;
                $tuple .= $character;

                continue;
            }

            if ($character === '(') {
                $depth++;
                $tuple .= $character;

                continue;
            }

            if ($character === ')') {
                $depth--;

                if ($depth === 0) {
                    $values = $this->parseTupleValues($tuple);

                    if (count($values) !== count($columns)) {
                        throw new RuntimeException(sprintf(
                            'Legacy SQL parse error in %s. Expected %d values, got %d.',
                            $path,
                            count($columns),
                            count($values)
                        ));
                    }

                    $row = array_combine($columns, $values);

                    if ($row === false) {
                        throw new RuntimeException("Unable to parse a registration row from {$path}.");
                    }

                    yield $row;
                    $tuple = '';

                    continue;
                }

                $tuple .= $character;

                continue;
            }

            $tuple .= $character;
        }

        throw new RuntimeException("The registrations INSERT statement in {$path} is not terminated.");
    }

    /**
     * @return list<mixed>
     */
    private function parseTupleValues(string $tuple): array
    {
        $values = [];
        $current = '';
        $insideString = false;
        $length = strlen($tuple);

        for ($index = 0; $index < $length; $index++) {
            $character = $tuple[$index];

            if ($insideString) {
                if ($character === '\\' && $index + 1 < $length) {
                    $next = $tuple[++$index];
                    $current .= match ($next) {
                        'n' => "\n",
                        'r' => "\r",
                        't' => "\t",
                        default => $next,
                    };

                    continue;
                }

                if ($character === "'") {
                    if ($index + 1 < $length && $tuple[$index + 1] === "'") {
                        $current .= "'";
                        $index++;

                        continue;
                    }

                    $insideString = false;

                    continue;
                }

                $current .= $character;

                continue;
            }

            if ($character === "'") {
                $insideString = true;

                continue;
            }

            if ($character === ',') {
                $values[] = $this->normalizeParsedValue($current);
                $current = '';

                continue;
            }

            $current .= $character;
        }

        $values[] = $this->normalizeParsedValue($current);

        return $values;
    }

    private function normalizeParsedValue(string $value): mixed
    {
        $value = trim($value);

        return strcasecmp($value, 'NULL') === 0 ? null : $value;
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

    private function normalizeGender(mixed $value): ?string
    {
        return match (strtolower((string) $this->nullableText($value))) {
            'male' => 'male',
            'female' => 'female',
            'other' => 'other',
            default => null,
        };
    }
}
