<?php

use App\Models\AllocationLevel;
use App\Models\Barangay;
use App\Models\Municipality;
use App\Models\Province;
use Database\Seeders\AllocationLevelSeeder;
use Database\Seeders\MunicipalitySeeder;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('allocation levels contain province municipality and barangay', function () {
    $this->seed(AllocationLevelSeeder::class);

    expect(AllocationLevel::query()->pluck('name')->all())
        ->toBe(['Province', 'Municipality', 'Barangay']);
});

test('location records do not require province or municipality foreign keys', function () {
    $provinceLevel = AllocationLevel::factory()->create(['name' => 'Province']);
    $municipalityLevel = AllocationLevel::factory()->create(['name' => 'Municipality']);
    $barangayLevel = AllocationLevel::factory()->create(['name' => 'Barangay']);

    $province = Province::factory()->create([
        'allocation_level_id' => $provinceLevel->id,
        'province_name' => 'Test Province',
        'governor_name' => 'Test Governor',
    ]);
    $municipality = Municipality::factory()->create([
        'allocation_level_id' => $municipalityLevel->id,
        'municipality_name' => 'Test Municipality',
        'mayor_name' => 'Test Mayor',
    ]);
    $barangay = Barangay::factory()->create([
        'allocation_level_id' => $barangayLevel->id,
        'barangay_name' => 'Test Barangay',
        'chairman_name' => 'Test Chairman',
    ]);

    expect($province->province_name)->toBe('Test Province');
    expect($municipality->municipality_name)->toBe('Test Municipality');
    expect($barangay->barangay_name)->toBe('Test Barangay');
});

test('provinces municipalities and barangays can be linked', function () {
    $this->seed(AllocationLevelSeeder::class);

    $province = Province::factory()->create([
        'allocation_level_id' => AllocationLevel::where('name', 'Province')->sole()->id,
    ]);
    $municipality = Municipality::factory()->create([
        'allocation_level_id' => AllocationLevel::where('name', 'Municipality')->sole()->id,
        'province_id' => $province->id,
    ]);
    $barangay = Barangay::factory()->create([
        'allocation_level_id' => AllocationLevel::where('name', 'Barangay')->sole()->id,
        'municipality_id' => $municipality->id,
    ]);

    expect($province->municipalities->modelKeys())->toBe([$municipality->id])
        ->and($municipality->province->id)->toBe($province->id)
        ->and($municipality->barangays->modelKeys())->toBe([$barangay->id])
        ->and($barangay->municipality->id)->toBe($municipality->id);

    expect(fn () => $province->delete())->toThrow(QueryException::class);
    expect(fn () => $municipality->delete())->toThrow(QueryException::class);
    expect(fn () => $barangay->update(['municipality_id' => $municipality->id + 1000]))
        ->toThrow(QueryException::class);
});

test('location links migration preserves existing unassigned records', function () {
    $this->seed(AllocationLevelSeeder::class);
    $migration = require database_path('migrations/2026_11_25_025211_connect_provinces_municipalities_and_barangays.php');
    $migration->down();

    $municipality = Municipality::factory()->create([
        'allocation_level_id' => AllocationLevel::where('name', 'Municipality')->sole()->id,
    ]);
    $barangay = Barangay::factory()->create([
        'allocation_level_id' => AllocationLevel::where('name', 'Barangay')->sole()->id,
    ]);

    $migration->up();

    expect($municipality->fresh()->province_id)->toBeNull()
        ->and($barangay->fresh()->municipality_id)->toBeNull();
});

test('official name migration backfills matching workbook entries without guessing or overwriting', function () {
    $migration = require database_path('migrations/2026_12_22_031425_add_official_name_parts_to_locations.php');
    $migration->down();

    $provinceLevel = AllocationLevel::factory()->create(['name' => 'Province']);
    $municipalityLevel = AllocationLevel::factory()->create(['name' => 'Municipality']);
    $barangayLevel = AllocationLevel::factory()->create(['name' => 'Barangay']);
    $province = Province::factory()->create([
        'allocation_level_id' => $provinceLevel->id,
        'province_name' => 'Leyte',
        'governor_name' => 'CARLOS JERICHO L. PETILLA',
    ]);
    $municipality = Municipality::factory()->create([
        'allocation_level_id' => $municipalityLevel->id,
        'province_id' => $province->id,
        'municipality_name' => 'LEYTE',
        'mayor_name' => 'JED C. GRANADOS',
    ]);
    $barangay = Barangay::factory()->create([
        'allocation_level_id' => $barangayLevel->id,
        'municipality_id' => $municipality->id,
        'barangay_name' => 'Baco',
        'chairman_name' => 'EDGAR V. DELA ROSA',
    ]);
    $placeholder = Barangay::factory()->create([
        'allocation_level_id' => $barangayLevel->id,
        'municipality_id' => $municipality->id,
        'barangay_name' => 'Palarao',
        'chairman_name' => 'THE BARANGAY CHAIRPERSON',
    ]);
    $changed = Barangay::factory()->create([
        'allocation_level_id' => $barangayLevel->id,
        'municipality_id' => $municipality->id,
        'barangay_name' => 'Bachao',
        'chairman_name' => 'Different Official',
    ]);

    Log::spy();
    $migration->up();

    expect($province->fresh()->official_first_name)->toBe('CARLOS JERICHO')
        ->and($province->fresh()->official_middle_initial)->toBe('L.')
        ->and($province->fresh()->official_last_name)->toBe('PETILLA')
        ->and($municipality->fresh()->official_last_name)->toBe('GRANADOS')
        ->and($barangay->fresh()->official_first_name)->toBe('EDGAR')
        ->and($barangay->fresh()->official_last_name)->toBe('DELA ROSA')
        ->and($placeholder->fresh()->official_first_name)->toBeNull()
        ->and($placeholder->fresh()->official_name)->toBe('THE BARANGAY CHAIRPERSON')
        ->and($changed->fresh()->official_first_name)->toBeNull()
        ->and($changed->fresh()->official_name)->toBe('Different Official');
    Log::shouldHaveReceived('warning')->once()->with(
        'Some location official names were not split because the source was incomplete or did not match.',
        ['table' => 'barangays', 'count' => 2],
    );
    expect(fn () => $migration->down())->toThrow(RuntimeException::class, 'Cannot remove populated official name fields.');
});

test('structured official names remain consistent and reject incomplete or legacy-only edits', function () {
    $province = Province::factory()->create([
        'official_first_name' => 'Ana Maria',
        'official_middle_initial' => 'B.',
        'official_last_name' => 'De la Cruz',
        'official_suffix' => null,
    ]);

    $province->update(['official_suffix' => 'Jr.']);

    expect($province->fresh()->official_name)->toBe('Ana Maria B. De la Cruz Jr.')
        ->and($province->fresh()->governor_name)->toBe('Ana Maria B. De la Cruz Jr.');
    expect(fn () => $province->update(['governor_name' => 'Different Official']))
        ->toThrow(ValidationException::class);
    expect(fn () => Province::factory()->create(['official_first_name' => 'Incomplete']))
        ->toThrow(ValidationException::class);
    expect($province->fresh()->official_name)->toBe('Ana Maria B. De la Cruz Jr.');
});

test('province seeder creates the eastern visayas provinces', function () {
    $this->seed([
        AllocationLevelSeeder::class,
        ProvinceSeeder::class,
    ]);

    expect(Province::query()->pluck('province_name')->all())
        ->toEqualCanonicalizing([
            'Biliran',
            'Eastern Samar',
            'Leyte',
            'Northern Samar',
            'Southern Leyte',
            'Samar',
        ]);

    expect(Province::where('province_name', 'Biliran')->firstOrFail()->governor_name)
        ->toBe('Rogelio J. Espina');
    expect(Province::query()->count())->toBe(6);
});

test('biliran municipalities are seeded without duplicating or overwriting mayors', function () {
    $this->seed([AllocationLevelSeeder::class, ProvinceSeeder::class, MunicipalitySeeder::class]);

    $biliran = Province::where('province_name', 'Biliran')->sole();
    $level = AllocationLevel::where('name', 'Municipality')->sole();
    $municipalities = $biliran->municipalities();

    expect($municipalities->pluck('municipality_name')->all())
        ->toEqualCanonicalizing(['ALMERIA', 'BILIRAN', 'CABUCGAYAN', 'CAIBIRAN', 'CULABA', 'KAWAYAN', 'MARIPIPI', 'NAVAL'])
        ->and($municipalities->where('allocation_level_id', $level->id)->count())->toBe(8)
        ->and($biliran->municipalities()->whereNull('mayor_name')->count())->toBe(8);

    $biliran->municipalities()->where('municipality_name', 'NAVAL')->update(['mayor_name' => 'Existing Mayor']);
    $this->seed(MunicipalitySeeder::class);

    expect($biliran->municipalities()->count())->toBe(8)
        ->and($biliran->municipalities()->where('municipality_name', 'NAVAL')->sole()->mayor_name)->toBe('Existing Mayor');
});

test('eastern samar municipalities are linked to their province and can be seeded again', function () {
    $this->seed([AllocationLevelSeeder::class, ProvinceSeeder::class]);

    $easternSamar = Province::where('province_name', 'Eastern Samar')->sole();
    $biliran = Province::where('province_name', 'Biliran')->sole();
    $level = AllocationLevel::where('name', 'Municipality')->sole();

    Municipality::factory()->create([
        'province_id' => $easternSamar->id,
        'allocation_level_id' => $level->id,
        'municipality_name' => 'DOLORES',
        'mayor_name' => 'Existing Mayor',
    ]);
    Municipality::factory()->create([
        'province_id' => $biliran->id,
        'allocation_level_id' => $level->id,
        'municipality_name' => 'DOLORES',
        'mayor_name' => 'Other Mayor',
    ]);

    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect($easternSamar->municipalities()->pluck('municipality_name')->all())
        ->toEqualCanonicalizing([
            'ARTECHE', 'BALANGIGA', 'BALANGKAYAN', 'BORONGAN CITY', 'CAN-AVID',
            'DOLORES', 'GENERAL MACARTHUR', 'GIPORLOS', 'GUIUAN', 'HERNANI',
            'JIPAPAD', 'LAWAAN', 'LLORENTE', 'MASLOG', 'MAYDOLONG', 'MERCEDES',
            'ORAS', 'QUINAPONDAN', 'SALCEDO', 'SAN JULIAN', 'SAN POLICARPO',
            'SULAT', 'TAFT',
        ])
        ->and($easternSamar->municipalities()->where('allocation_level_id', $level->id)->count())->toBe(23)
        ->and($easternSamar->municipalities()->whereNull('mayor_name')->count())->toBe(22)
        ->and($easternSamar->municipalities()->where('municipality_name', 'DOLORES')->sole()->mayor_name)->toBe('Existing Mayor')
        ->and($biliran->municipalities()->where('municipality_name', 'DOLORES')->sole()->mayor_name)->toBe('Other Mayor');
});

test('leyte municipalities are linked to their province without overwriting existing mayors', function () {
    $this->seed([AllocationLevelSeeder::class, ProvinceSeeder::class]);

    $leyte = Province::where('province_name', 'Leyte')->sole();
    $level = AllocationLevel::where('name', 'Municipality')->sole();
    Municipality::factory()->create([
        'province_id' => $leyte->id,
        'allocation_level_id' => $level->id,
        'municipality_name' => 'PALO',
        'mayor_name' => 'Existing Mayor',
    ]);

    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect($leyte->municipalities()->pluck('municipality_name')->all())
        ->toEqualCanonicalizing([
            'ABUYOG', 'ALANGALANG', 'ALBUERA', 'BABATNGON', 'BARUGO', 'BATO',
            'BAYBAY CITY', 'BURAUEN', 'CALUBIAN', 'CAPOOCAN', 'CARIGARA',
            'DAGAMI', 'DULAG', 'HILONGOS', 'HINDANG', 'INOPACAN', 'ISABEL',
            'JARO', 'JAVIER (BUGHO)', 'JULITA', 'KANANGA', 'LA PAZ', 'LEYTE',
            'MACARTHUR', 'MAHAPLAG', 'MATAG-OB', 'MATALOM', 'MAYORGA', 'MERIDA',
            'ORMOC CITY', 'PALO', 'PALOMPON', 'PASTRANA', 'SAN ISIDRO', 'SAN MIGUEL',
            'SANTA FE', 'TABANGO', 'TABONTABON', 'TACLOBAN CITY', 'TANAUAN',
            'TOLOSA', 'TUNGA', 'VILLABA',
        ])
        ->and($leyte->municipalities()->where('allocation_level_id', $level->id)->count())->toBe(43)
        ->and($leyte->municipalities()->whereNull('mayor_name')->count())->toBe(42)
        ->and($leyte->municipalities()->where('municipality_name', 'PALO')->sole()->mayor_name)->toBe('Existing Mayor');
});

test('northern samar municipalities are linked to their province without overwriting existing mayors', function () {
    $this->seed([AllocationLevelSeeder::class, ProvinceSeeder::class]);

    $northernSamar = Province::where('province_name', 'Northern Samar')->sole();
    $level = AllocationLevel::where('name', 'Municipality')->sole();
    Municipality::factory()->create([
        'province_id' => $northernSamar->id,
        'allocation_level_id' => $level->id,
        'municipality_name' => 'ALLEN',
        'mayor_name' => 'Existing Mayor',
    ]);

    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect($northernSamar->municipalities()->pluck('municipality_name')->all())
        ->toEqualCanonicalizing([
            'ALLEN', 'BIRI', 'BOBON', 'CAPUL', 'CATARMAN (Capital)', 'CATUBIG',
            'GAMAY', 'LAOANG', 'LAPINIG', 'LAS NAVAS', 'LAVEZARES', 'LOPE DE VEGA',
            'MAPANAS', 'MONDRAGON', 'PALAPAG', 'PAMBUJAN', 'ROSARIO', 'SAN ANTONIO',
            'SAN ISIDRO', 'SAN JOSE', 'SAN ROQUE', 'SAN VICENTE', 'SILVINO LOBOS',
            'VICTORIA',
        ])
        ->and($northernSamar->municipalities()->where('allocation_level_id', $level->id)->count())->toBe(24)
        ->and($northernSamar->municipalities()->whereNull('mayor_name')->count())->toBe(23)
        ->and($northernSamar->municipalities()->where('municipality_name', 'ALLEN')->sole()->mayor_name)->toBe('Existing Mayor');
});

test('southern leyte municipalities are linked to their province without overwriting existing mayors', function () {
    $this->seed([AllocationLevelSeeder::class, ProvinceSeeder::class]);

    $southernLeyte = Province::where('province_name', 'Southern Leyte')->sole();
    $level = AllocationLevel::where('name', 'Municipality')->sole();
    Municipality::factory()->create([
        'province_id' => $southernLeyte->id,
        'allocation_level_id' => $level->id,
        'municipality_name' => 'SOGOD',
        'mayor_name' => 'Existing Mayor',
    ]);

    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect($southernLeyte->municipalities()->pluck('municipality_name')->all())
        ->toEqualCanonicalizing([
            'ANAHAWAN', 'BONTOC', 'HINUNANGAN', 'HINUNDAYAN', 'LIBAGON', 'LILOAN',
            'LIMASAWA', 'MAASIN CITY', 'MACROHON', 'MALITBOG', 'PADRE BURGOS',
            'PINTUYAN', 'SAINT BERNARD', 'SAN FRANCISCO', 'SAN JUAN (CABALIAN)',
            'SAN RICARDO', 'SILAGO', 'SOGOD', 'TOMAS OPPUS',
        ])
        ->and($southernLeyte->municipalities()->where('allocation_level_id', $level->id)->count())->toBe(19)
        ->and($southernLeyte->municipalities()->whereNull('mayor_name')->count())->toBe(18)
        ->and($southernLeyte->municipalities()->where('municipality_name', 'SOGOD')->sole()->mayor_name)->toBe('Existing Mayor');
});

test('samar municipalities are linked to their province without overwriting existing mayors', function () {
    $this->seed([AllocationLevelSeeder::class, ProvinceSeeder::class]);

    $samar = Province::where('province_name', 'Samar')->sole();
    $level = AllocationLevel::where('name', 'Municipality')->sole();
    Municipality::factory()->create([
        'province_id' => $samar->id,
        'allocation_level_id' => $level->id,
        'municipality_name' => 'BASEY',
        'mayor_name' => 'Existing Mayor',
    ]);

    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect($samar->municipalities()->pluck('municipality_name')->all())
        ->toEqualCanonicalizing([
            'ALMAGRO', 'BASEY', 'CALBAYOG CITY', 'CALBIGA', 'CATBALOGAN CITY',
            'DARAM', 'GANDARA', 'HINABANGAN', 'JIABONG', 'MARABUT', 'MATUGUINAO',
            'MOTIONG', 'PAGSANGHAN', 'PARANAS (WRIGHT)', 'PINABACDAO', 'SAN JORGE',
            'SAN JOSE DE BUAN', 'SAN SEBASTIAN', 'SANTA MARGARITA', 'SANTA RITA',
            'SANTO NIÑO', 'TAGAPUL-AN', 'TALALORA', 'TARANGNAN', 'VILLAREAL',
            'ZUMARRAGA',
        ])
        ->and($samar->municipalities()->where('allocation_level_id', $level->id)->count())->toBe(26)
        ->and($samar->municipalities()->whereNull('mayor_name')->count())->toBe(25)
        ->and($samar->municipalities()->where('municipality_name', 'BASEY')->sole()->mayor_name)->toBe('Existing Mayor');
});
