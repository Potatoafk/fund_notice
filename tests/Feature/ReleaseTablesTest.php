<?php

use App\Models\Release;
use App\Models\ReleaseType;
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
