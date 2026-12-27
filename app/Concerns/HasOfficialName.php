<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Validation\ValidationException;

trait HasOfficialName
{
    /** @return array<int, string> */
    private static function officialNameColumns(): array
    {
        return ['official_first_name', 'official_middle_initial', 'official_last_name', 'official_suffix'];
    }

    abstract protected function legacyOfficialNameColumn(): string;

    protected static function bootHasOfficialName(): void
    {
        static::saving(function (self $location): void {
            $columns = self::officialNameColumns();
            $partsChanged = $location->isDirty($columns);
            $parts = array_map(fn (string $column): string => trim((string) $location->getAttribute($column)), $columns);

            if (! $partsChanged) {
                if ($location->isDirty($location->legacyOfficialNameColumn()) && ($parts[0] !== '' || $parts[2] !== '')) {
                    throw ValidationException::withMessages([
                        'official_first_name' => 'Update the official name using its separate fields.',
                    ]);
                }

                return;
            }

            if (count(array_filter($parts, fn (string $part): bool => $part !== '')) === 0) {
                return;
            }

            if ($parts[0] === '' || $parts[2] === '') {
                throw ValidationException::withMessages([
                    'official_first_name' => 'The official first and last names are required together.',
                ]);
            }

            $location->setAttribute(
                $location->legacyOfficialNameColumn(),
                implode(' ', array_filter($parts, fn (string $part): bool => $part !== '')),
            );
        });
    }

    /** @return Attribute<string|null, never> */
    protected function officialName(): Attribute
    {
        return Attribute::get(function (): ?string {
            $parts = array_map(fn (string $column): string => trim((string) $this->getAttribute($column)), self::officialNameColumns());
            if ($parts[0] !== '' && $parts[2] !== '') {
                return implode(' ', array_filter($parts, fn (string $part): bool => $part !== ''));
            }

            if (count(array_filter($parts, fn (string $part): bool => $part !== '')) > 0) {
                throw new \UnexpectedValueException('The stored official name is missing a first or last name.');
            }

            return $this->getAttribute($this->legacyOfficialNameColumn());
        });
    }
}
