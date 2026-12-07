<?php

namespace Database\Seeders;

use App\Models\AllocationLevel;
use App\Models\Bank;
use App\Models\BankBranch;
use App\Models\Barangay;
use App\Models\Municipality;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SplFileObject;

class LocationDirectorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $barangayLevel = AllocationLevel::where('name', 'Barangay')->firstOrFail();
            $provinces = $this->indexUnique(Province::all(), fn (Province $province): string => $this->key($province->province_name));
            $municipalities = $this->indexUnique(
                Municipality::whereNotNull('province_id')->get(),
                fn (Municipality $municipality): string => $municipality->province_id.':'.$this->key($municipality->municipality_name),
            );
            $barangays = $this->indexUnique(
                Barangay::whereNotNull('municipality_id')->get(),
                fn (Barangay $barangay): string => $barangay->municipality_id.':'.$this->key($barangay->barangay_name),
            );
            $banks = $this->indexUnique(Bank::all(), fn (Bank $bank): string => $this->key($bank->bank_name));
            $branches = $this->indexUnique(
                BankBranch::all(),
                fn (BankBranch $branch): string => $branch->bank_id.':'.$this->key($branch->branch_name),
            );

            $file = new SplFileObject(database_path('seeders/location-directory.csv'));
            $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY);
            $file->setCsvControl(',', '"', '');
            $header = $file->fgetcsv();
            if ($header !== ['level', 'province', 'municipality', 'barangay', 'official', 'bank', 'branch']) {
                throw new RuntimeException('Invalid location directory CSV header.');
            }

            $seen = [];
            while (! $file->eof()) {
                $row = $file->fgetcsv();
                if ($row === false || $row === [null]) {
                    continue;
                }
                if (count($row) !== 7 || in_array(null, $row, true)) {
                    throw new RuntimeException('Invalid location directory CSV row '.$file->key().'.');
                }
                [$level, $provinceName, $municipalityName, $barangayName, $official, $bankName, $branchName] = $row;
                if (! $provinceName || ! $official || ! $bankName || ! $branchName) {
                    throw new RuntimeException('Missing required location directory data on row '.$file->key().'.');
                }
                $province = $provinces[$this->key($provinceName)] ?? throw new RuntimeException("Unknown province: {$provinceName}");
                $bank = $banks[$this->key($bankName)] ?? throw new RuntimeException("Unknown bank: {$bankName}");
                $branchKey = $bank->id.':'.$this->key($branchName);
                $branch = $branches[$branchKey] ??= BankBranch::create(['bank_id' => $bank->id, 'branch_name' => $branchName]);

                if ($level === 'Province') {
                    $locationKey = 'province:'.$province->id;
                    $location = $province;
                    $officialField = 'governor_name';
                } elseif ($level === 'Municipality' || $level === 'Barangay') {
                    $municipalityKey = $province->id.':'.$this->key($municipalityName);
                    $municipality = $municipalities[$municipalityKey] ?? throw new RuntimeException("Unknown municipality: {$provinceName} / {$municipalityName}");
                    if ($level === 'Municipality') {
                        $locationKey = 'municipality:'.$municipality->id;
                        $location = $municipality;
                        $officialField = 'mayor_name';
                    } else {
                        if (! $barangayName) {
                            throw new RuntimeException('Missing barangay on row '.$file->key().'.');
                        }
                        $barangayKey = $municipality->id.':'.$this->key($barangayName);
                        $locationKey = 'barangay:'.$barangayKey;
                        $location = $barangays[$barangayKey] ??= new Barangay([
                            'municipality_id' => $municipality->id,
                            'allocation_level_id' => $barangayLevel->id,
                            'barangay_name' => $barangayName,
                        ]);
                        $officialField = 'chairman_name';
                    }
                } else {
                    throw new RuntimeException("Unknown location level: {$level}");
                }
                if (isset($seen[$locationKey])) {
                    throw new RuntimeException("Duplicate location in directory: {$locationKey}");
                }
                $seen[$locationKey] = true;
                $location->fill([$officialField => $official, 'bank_branch_id' => $branch->id])->save();
            }
        });
    }

    /**
     * @template T
     *
     * @param  iterable<T>  $items
     * @param  callable(T): string  $key
     * @return array<string, T>
     */
    private function indexUnique(iterable $items, callable $key): array
    {
        $indexed = [];
        foreach ($items as $item) {
            $itemKey = $key($item);
            if (isset($indexed[$itemKey])) {
                throw new RuntimeException("Ambiguous existing location or bank: {$itemKey}");
            }
            $indexed[$itemKey] = $item;
        }

        return $indexed;
    }

    private function key(string $value): string
    {
        return mb_strtolower(trim($value));
    }
}
