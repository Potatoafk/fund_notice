<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const TABLES = ['provinces', 'municipalities', 'barangays'];

    private const COLUMNS = ['official_last_name', 'official_first_name', 'official_middle_initial', 'official_suffix'];

    public function up(): void
    {
        $hasLocations = collect(self::TABLES)->contains(fn (string $table): bool => DB::table($table)->exists());
        $directory = $hasLocations ? $this->directory() : [];

        foreach (self::TABLES as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                foreach (self::COLUMNS as $column) {
                    $table->string($column)->nullable();
                }
            });
        }

        if (! $hasLocations) {
            return;
        }

        $this->backfill(
            'provinces',
            'governor_name',
            DB::table('provinces as location')
                ->select('location.id', 'location.province_name', 'location.governor_name as original_name'),
            'Province',
            $directory,
        );
        $this->backfill(
            'municipalities',
            'mayor_name',
            DB::table('municipalities as location')
                ->leftJoin('provinces as province', 'province.id', '=', 'location.province_id')
                ->select('location.id', 'province.province_name', 'location.municipality_name', 'location.mayor_name as original_name'),
            'Municipality',
            $directory,
        );
        $this->backfill(
            'barangays',
            'chairman_name',
            DB::table('barangays as location')
                ->leftJoin('municipalities as municipality', 'municipality.id', '=', 'location.municipality_id')
                ->leftJoin('provinces as province', 'province.id', '=', 'municipality.province_id')
                ->select('location.id', 'province.province_name', 'municipality.municipality_name', 'location.barangay_name', 'location.chairman_name as original_name'),
            'Barangay',
            $directory,
        );
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            $hasNames = DB::table($tableName)->where(function (Builder $query): void {
                foreach (self::COLUMNS as $column) {
                    $query->orWhereNotNull($column);
                }
            })->exists();

            if ($hasNames) {
                throw new RuntimeException('Cannot remove populated official name fields. Back up or clear the fields before rolling back.');
            }
        }

        foreach (self::TABLES as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn(self::COLUMNS);
            });
        }
    }

    /** @return array<string, array{original: string, parts: array<string, string|null>}> */
    private function directory(): array
    {
        $file = new SplFileObject(database_path('seeders/location-directory.csv'));
        $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY);
        $file->setCsvControl(',', '"', '');
        $header = $file->fgetcsv();
        if ($header !== ['level', 'province', 'municipality', 'barangay', 'official', 'bank', 'branch', ...self::COLUMNS]) {
            throw new RuntimeException('Invalid structured location directory CSV header.');
        }

        $directory = [];
        while (! $file->eof()) {
            $row = $file->fgetcsv();
            if ($row === false || $row === [null]) {
                continue;
            }
            if (count($row) !== 11 || in_array(null, $row, true)) {
                throw new RuntimeException('Invalid structured location directory CSV row '.$file->key().'.');
            }
            [$level, $province, $municipality, $barangay, $original, , , $lastName, $firstName, $middleInitial, $suffix] = $row;
            $key = $this->key($level, $province, $municipality, $barangay);
            if (isset($directory[$key])) {
                throw new RuntimeException('Duplicate location in structured directory on row '.$file->key().'.');
            }
            $directory[$key] = [
                'original' => $original,
                'parts' => [
                    'official_last_name' => $lastName !== '' ? $lastName : null,
                    'official_first_name' => $firstName !== '' ? $firstName : null,
                    'official_middle_initial' => $middleInitial !== '' ? $middleInitial : null,
                    'official_suffix' => $suffix !== '' ? $suffix : null,
                ],
            ];
        }

        return $directory;
    }

    /** @param array<string, array{original: string, parts: array<string, string|null>}> $directory */
    private function backfill(string $table, string $legacyColumn, Builder $query, string $level, array $directory): void
    {
        $skipped = 0;
        $query->chunkById(250, function ($records) use ($table, $legacyColumn, $level, $directory, &$skipped): void {
            foreach ($records as $record) {
                $key = $this->key(
                    $level,
                    $record->province_name ?? '',
                    $record->municipality_name ?? '',
                    $record->barangay_name ?? '',
                );
                $entry = $directory[$key] ?? null;
                if ($entry === null
                    || $entry['parts']['official_first_name'] === null
                    || $entry['parts']['official_last_name'] === null
                    || $this->normalized((string) $record->original_name) !== $this->normalized($entry['original'])) {
                    $skipped++;

                    continue;
                }

                $updated = DB::table($table)
                    ->where('id', $record->id)
                    ->where($legacyColumn, $record->original_name)
                    ->update($entry['parts']);
                if ($updated !== 1) {
                    $skipped++;
                }
            }
        }, 'location.id', 'id');

        if ($skipped > 0) {
            Log::warning('Some location official names were not split because the source was incomplete or did not match.', [
                'table' => $table,
                'count' => $skipped,
            ]);
        }
    }

    private function key(string $level, string $province, string $municipality, string $barangay): string
    {
        return implode('|', array_map($this->normalized(...), [$level, $province, $municipality, $barangay]));
    }

    private function normalized(string $value): string
    {
        return mb_strtolower(Str::squish($value));
    }
};
