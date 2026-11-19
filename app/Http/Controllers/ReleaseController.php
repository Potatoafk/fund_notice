<?php

namespace App\Http\Controllers;

use App\Models\Release;
use App\Models\ReleaseType;
use Inertia\Inertia;
use Inertia\Response;

class ReleaseController extends Controller
{
    public function show(string $releaseName): Response
    {
        $release = Release::where('release_name', strtoupper($releaseName))->firstOrFail();

        return Inertia::render('releases/show', [
            'release' => [
                'id' => $release->id,
                'name' => $release->release_name,
            ],
        ]);
    }

    public function lgsfTypes(): Response
    {
        $release = Release::where('release_name', 'LGSF')->firstOrFail();

        return Inertia::render('releases/lgsf/types', [
            'release' => [
                'id' => $release->id,
                'name' => $release->release_name,
            ],
            'types' => $release->types()
                ->orderBy('release_type')
                ->get(['id', 'release_type'])
                ->map(fn (ReleaseType $type): array => [
                    'id' => $type->id,
                    'name' => $type->release_type,
                ]),
        ]);
    }

    public function sharedType(string $type): Response
    {
        $releaseType = $this->findLgsfType($type);
        abort_unless(in_array($releaseType->release_type, ['FA', 'GGGP', 'SAFPB', 'SBDB', 'NDRRF'], true), 404);

        return Inertia::render('releases/lgsf/shared', [
            'releaseName' => 'LGSF',
            'type' => $releaseType->release_type,
        ]);
    }

    public function specialType(string $type): Response
    {
        $releaseType = $this->findLgsfType($type);
        abort_unless(in_array($releaseType->release_type, ['FCF', 'GEF'], true), 404);

        return Inertia::render('releases/lgsf/special', [
            'releaseName' => 'LGSF',
            'type' => $releaseType->release_type,
        ]);
    }

    private function findLgsfType(string $type): ReleaseType
    {
        $typeName = strtoupper($type);

        abort_unless(in_array($typeName, ['FA', 'GGGP', 'SAFPB', 'FCF', 'GEF', 'SBDB', 'NDRRF'], true), 404);

        return ReleaseType::where('release_type', $typeName)
            ->whereHas('release', fn ($query) => $query->where('release_name', 'LGSF'))
            ->firstOrFail();
    }
}
