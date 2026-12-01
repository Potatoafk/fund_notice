<?php

namespace App\Http\Controllers;

use App\Models\AllottedPlace;
use App\Models\FundAllocation;
use App\Models\ReceivingTransaction;
use App\Support\Amount;
use App\Support\XlsxWorkbook;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    private const PROJECT_RELATIONS = [
        'allocations.places.province',
        'allocations.places.municipality.province',
        'allocations.places.barangay.municipality.province',
        'allocations.places.bankBranch',
        'allocations.places.projects',
    ];

    /**
     * One row per transaction. Direct releases (NTA, PGF, SSNT) are included at their full amount.
     */
    public function index(): Response
    {
        $rows = ReceivingTransaction::query()
            ->with(['fundNumber', 'release', 'releaseType', 'bank', 'allocations.places.projects'])
            ->latest()
            ->orderByDesc('id')
            ->get()
            ->map(fn (ReceivingTransaction $transaction): array => $this->summaryRow($transaction));

        return Inertia::render('reports/index', ['rows' => $rows]);
    }

    /**
     * The projects of one transaction, grouped by their allotted place.
     */
    public function show(ReceivingTransaction $receivingTransaction): Response
    {
        $receivingTransaction->load(['fundNumber', 'release', 'releaseType', 'bank', ...self::PROJECT_RELATIONS]);

        abort_if($receivingTransaction->allocations->isEmpty(), 404);

        return Inertia::render('reports/show', [
            'transaction' => [
                'id' => $receivingTransaction->id,
                'batch_number' => $receivingTransaction->batch_number,
                'transaction_date' => $receivingTransaction->transaction_date?->format('Y-m-d'),
                'release_name' => $receivingTransaction->release->release_name,
                'release_type' => $receivingTransaction->releaseType?->release_type,
                'fund_number' => $receivingTransaction->fundNumber->fund_number,
                'saro_number' => $receivingTransaction->saro_number,
                'nca_number' => $receivingTransaction->nca_number,
                'status' => $receivingTransaction->status,
                'bank_name' => $receivingTransaction->bank->bank_name,
            ],
            'projects' => $this->projectRows($receivingTransaction),
        ]);
    }

    /**
     * Downloads the chosen transactions as a workbook: a summary sheet and a projects sheet.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:1000'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $transactions = ReceivingTransaction::query()
            ->whereIn('id', $validated['ids'])
            ->with(['fundNumber', 'release', 'releaseType', 'bank', ...self::PROJECT_RELATIONS])
            ->latest()
            ->orderByDesc('id')
            ->get();

        abort_if($transactions->isEmpty(), 404);

        $summaryRows = [];
        $projectRows = [];
        $allocatedCents = 0;
        $projectCents = 0;
        $projectCount = 0;

        foreach ($transactions as $transaction) {
            $summary = $this->summaryRow($transaction);
            $allocatedCents += Amount::toCents($summary['allocated_amount']);
            $summaryRows[] = [
                $summary['transaction_date'],
                $summary['batch_number'],
                $summary['release_name'],
                $summary['release_type'],
                $summary['fund_number'],
                $summary['saro_number'],
                $summary['nca_number'],
                $summary['status'],
                $summary['bank_name'],
                $summary['place_count'],
                $summary['project_count'],
                $summary['allocated_amount'],
            ];

            foreach ($this->projectRows($transaction) as $project) {
                $projectCents += $project['amount'] === null ? 0 : Amount::toCents($project['amount']);
                $projectCount += $project['project_name'] === null ? 0 : 1;
                $projectRows[] = [
                    $transaction->id,
                    $summary['batch_number'],
                    $summary['fund_number'],
                    $project['level'],
                    $project['province'],
                    $project['municipality'],
                    $project['barangay'],
                    $project['bank_branch'],
                    $project['place_amount'],
                    $project['project_name'],
                    $project['amount'],
                ];
            }
        }

        $path = (new XlsxWorkbook)
            ->addSheet('Transactions', [
                ['title' => 'Date', 'type' => 'text'],
                ['title' => 'Batch', 'type' => 'text'],
                ['title' => 'Release', 'type' => 'text'],
                ['title' => 'Release type', 'type' => 'text'],
                ['title' => 'Fund no.', 'type' => 'text'],
                ['title' => 'SARO', 'type' => 'text'],
                ['title' => 'NCA', 'type' => 'text'],
                ['title' => 'Status', 'type' => 'text'],
                ['title' => 'Bank', 'type' => 'text'],
                ['title' => 'Places', 'type' => 'integer'],
                ['title' => 'Projects', 'type' => 'integer'],
                ['title' => 'Allocated', 'type' => 'money'],
            ], $summaryRows, ['Total', null, null, null, null, null, null, null, null, null, $projectCount, Amount::fromCents($allocatedCents)])
            ->addSheet('Projects', [
                ['title' => 'Transaction #', 'type' => 'integer'],
                ['title' => 'Batch', 'type' => 'text'],
                ['title' => 'Fund no.', 'type' => 'text'],
                ['title' => 'Level', 'type' => 'text'],
                ['title' => 'Province', 'type' => 'text'],
                ['title' => 'Municipality', 'type' => 'text'],
                ['title' => 'Barangay', 'type' => 'text'],
                ['title' => 'Branch', 'type' => 'text'],
                ['title' => 'Place amount', 'type' => 'money'],
                ['title' => 'Project', 'type' => 'text'],
                ['title' => 'Project amount', 'type' => 'money'],
            ], $projectRows, ['Total', null, null, null, null, null, null, null, null, null, Amount::fromCents($projectCents)])
            ->save();

        return response()
            ->download($path, 'fund-report-'.now()->format('Y-m-d').'.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend();
    }

    /**
     * @return array<string, mixed>
     */
    private function summaryRow(ReceivingTransaction $transaction): array
    {
        $places = $transaction->allocations->flatMap(fn (FundAllocation $allocation) => $allocation->places);

        return [
            'id' => $transaction->id,
            'batch_number' => $transaction->batch_number,
            'transaction_date' => $transaction->transaction_date?->format('Y-m-d'),
            'release_name' => $transaction->release->release_name,
            'release_type' => $transaction->releaseType?->release_type,
            'fund_number' => $transaction->fundNumber->fund_number,
            'saro_number' => $transaction->saro_number,
            'nca_number' => $transaction->nca_number,
            'status' => $transaction->status,
            'bank_name' => $transaction->bank->bank_name,
            'place_count' => $places->count(),
            'project_count' => $places->sum(fn (AllottedPlace $place): int => $place->projects->count()),
            'allocated_amount' => $transaction->requiresAllocation()
                ? Amount::fromCents($transaction->allocations->sum(
                    fn (FundAllocation $allocation): int => Amount::toCents($allocation->total_given_amount),
                ))
                : Amount::fromCents(Amount::toCents($transaction->total_amount)),
        ];
    }

    /**
     * One row per project, or one row per place when it has no projects.
     *
     * @return list<array<string, mixed>>
     */
    private function projectRows(ReceivingTransaction $transaction): array
    {
        $projects = [];

        foreach ($transaction->allocations as $allocation) {
            foreach ($allocation->places as $place) {
                $base = [
                    'bank_branch' => $place->bankBranch?->branch_name,
                    'place_amount' => $place->amount,
                    ...$this->location($place),
                ];

                if ($place->projects->isEmpty()) {
                    $projects[] = [...$base, 'id' => "place-{$place->id}", 'project_name' => null, 'amount' => null];

                    continue;
                }

                foreach ($place->projects as $project) {
                    $projects[] = [...$base, 'id' => "project-{$project->id}", 'project_name' => $project->name, 'amount' => $project->amount];
                }
            }
        }

        return $projects;
    }

    /**
     * @return array{level: string, province: ?string, municipality: ?string, barangay: ?string}
     */
    private function location(AllottedPlace $place): array
    {
        if ($place->barangay) {
            $municipality = $place->barangay->municipality;

            return [
                'level' => 'Barangay',
                'province' => $municipality?->province?->province_name,
                'municipality' => $municipality?->municipality_name,
                'barangay' => $place->barangay->barangay_name,
            ];
        }

        if ($place->municipality) {
            return [
                'level' => 'Municipality',
                'province' => $place->municipality->province?->province_name,
                'municipality' => $place->municipality->municipality_name,
                'barangay' => null,
            ];
        }

        return [
            'level' => 'Province',
            'province' => $place->province?->province_name,
            'municipality' => null,
            'barangay' => null,
        ];
    }
}
