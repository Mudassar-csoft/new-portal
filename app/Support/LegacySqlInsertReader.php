<?php

namespace App\Support;

use Generator;
use RuntimeException;

final class LegacySqlInsertReader
{
    /**
     * Read rows from INSERT statements for one table in a phpMyAdmin SQL export.
     *
     * @return Generator<int, array<string, mixed>>
     */
    public static function iterateTableRows(string $path, string $table): Generator
    {
        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException("Unable to read {$path}.");
        }

        $matches = [];
        $tablePattern = preg_quote($table, '/');
        $headersFound = preg_match_all(
            '/INSERT\s+INTO\s+`'.$tablePattern.'`\s*\((.*?)\)\s*VALUES\s*/is',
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

            yield from self::iterateStatementRows($contents, $start, $columns, $path);
        }
    }

    /**
     * @param  list<string>  $columns
     * @return Generator<int, array<string, mixed>>
     */
    private static function iterateStatementRows(string $contents, int $start, array $columns, string $path): Generator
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
                    $values = self::parseTupleValues($tuple);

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
                        throw new RuntimeException("Unable to parse a row from {$path}.");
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

        throw new RuntimeException("The {$path} INSERT statement is not terminated.");
    }

    /**
     * @return list<mixed>
     */
    private static function parseTupleValues(string $tuple): array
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
                $values[] = self::normalizeParsedValue($current);
                $current = '';

                continue;
            }

            $current .= $character;
        }

        $values[] = self::normalizeParsedValue($current);

        return $values;
    }

    private static function normalizeParsedValue(string $value): mixed
    {
        $value = trim($value);

        return strcasecmp($value, 'NULL') === 0 ? null : $value;
    }
}
