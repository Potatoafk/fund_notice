<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\FundNumber;
use App\Models\Release;
use App\Models\ReleaseType;
use Inertia\Inertia;
use Inertia\Response;

class ReleaseController extends Controller
{
    public function show(string $releaseName): Response
    {
        $release = Release::where('release_name', strtoupper($releaseName))->firstOrFail();

        if (in_array($release->release_name, ['NTA', 'PGF', 'SSNT'], true)) {
            return Inertia::render('releases/show', $this->receiptFormProps($release));
        }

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
        $release = $releaseType->release;

        return Inertia::render('releases/lgsf/shared', $this->receiptFormProps($release, $releaseType));
    }

    /**
     * @return array<string, mixed>
     */
    private function receiptFormProps(Release $release, ?ReleaseType $releaseType = null): array
    {
        return [
            'releaseName' => $release->release_name,
            'type' => $releaseType?->release_type,
            'release' => [
                'id' => $release->id,
                'name' => $release->release_name,
            ],
            'releaseType' => $releaseType ? [
                'id' => $releaseType->id,
                'name' => $releaseType->release_type,
            ] : null,
            'fundNumbers' => FundNumber::query()
                ->orderBy('fund_number')
                ->pluck('fund_number'),
            'banks' => Bank::query()
                ->orderBy('bank_name')
                ->get(['id', 'bank_name']),
            'defaultDate' => now()->toDateString(),
        ];
    }

    private function findLgsfType(string $type): ReleaseType
    {
        return ReleaseType::where('release_type', strtoupper($type))
            ->whereHas('release', fn ($query) => $query->where('release_name', 'LGSF'))
            ->firstOrFail();
    }
}
