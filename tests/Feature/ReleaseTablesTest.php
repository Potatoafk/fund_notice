<?php

use App\Models\Release;
use App\Models\ReleaseType;
use Database\Seeders\ReleaseSeeder;
use Database\Seeders\ReleaseTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a release can have multiple release types', function () {
    $release = Release::factory()->create([
        'release_name' => 'Fund Release',
    ]);

    foreach (range(1, 8) as $number) {
        ReleaseType::factory()->create([
            'release_id' => $release->id,
            'release_type' => "Type {$number}",
        ]);
    }

    expect($release->types)->toHaveCount(8);
    expect(Release::query()->where('release_name', 'Fund Release')->exists())->toBeTrue();
});

test('release seeders create the named releases and lgsf types', function () {
    $this->seed([
        ReleaseSeeder::class,
        ReleaseTypeSeeder::class,
    ]);
    $this->seed([
        ReleaseSeeder::class,
        ReleaseTypeSeeder::class,
    ]);

    expect(Release::query()->pluck('release_name')->all())
        ->toBe(['LGSF', 'PGF', 'SSNT', 'NTA', 'PCMB']);

    $lgsf = Release::where('release_name', 'LGSF')->firstOrFail();

    expect($lgsf->types()->pluck('release_type')->all())
        ->toEqualCanonicalizing(['FA', 'GGGP', 'SAFPB', 'FCF', 'GEF', 'SBDB', 'NDRRF']);

    expect(Release::query()->count())->toBe(5);
    expect(ReleaseType::query()->count())->toBe(7);
});
