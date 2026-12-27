<?php

namespace App\Http\Controllers;

use App\Models\AllottedPlace;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class NadaiController extends Controller
{
    private const RELATIONS = [
        'province',
        'municipality.province',
        'barangay.municipality.province',
        'bankBranch.bank',
        'fundAllocation.receivingTransaction.fundNumber',
        'fundAllocation.receivingTransaction.release',
        'fundAllocation.receivingTransaction.releaseType',
    ];

    public function index(): Response
    {
        $places = AllottedPlace::query()
            ->with(self::RELATIONS)
            ->orderByDesc('id')
            ->paginate(50)
            ->through(function (AllottedPlace $place): array {
                $transaction = $place->fundAllocation->receivingTransaction;

                return [
                    'id' => $place->id,
                    'transaction_id' => $transaction->id,
                    'batch_number' => $transaction->batch_number,
                    'fund_number' => $transaction->fundNumber->fund_number,
                    'release' => $transaction->release->release_name,
                    'release_type' => $transaction->releaseType?->release_type,
                    'place' => $this->location($place),
                    'amount' => $place->amount,
                ];
            });

        return Inertia::render('nadai/index', ['places' => $places]);
    }

    public function print(Request $request): HttpResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:allotted_places,id'],
        ]);

        $places = AllottedPlace::query()
            ->whereIn('id', $validated['ids'])
            ->with([...self::RELATIONS, 'projects'])
            ->orderByDesc('id')
            ->get();

        if ($places->count() !== count($validated['ids'])) {
            throw ValidationException::withMessages(['ids' => 'An allocation is no longer available. Please refresh the page.']);
        }

        $notices = $places->map(fn (AllottedPlace $place): array => [
            'place' => $place,
            'location' => $this->location($place),
        ]);

        $pageCount = 0;
        foreach ($notices as $notice) {
            $singlePdf = Pdf::loadView('nadai.pdf', ['notices' => collect([$notice])])
                ->setPaper('a4');
            $singlePdf->render();
            $noticePageCount = $singlePdf->getDomPDF()->getCanvas()->get_page_count();

            if ($noticePageCount > 2) {
                throw ValidationException::withMessages([
                    'ids' => "The notice for {$notice['location']} exceeds two pages. Review its project descriptions.",
                ]);
            }

            $pageCount += $noticePageCount;
        }

        $pdf = Pdf::loadView('nadai.pdf', ['notices' => $notices])->setPaper('a4');
        $pdf->render();

        if ($pdf->getDomPDF()->getCanvas()->get_page_count() !== $pageCount) {
            throw ValidationException::withMessages([
                'ids' => 'The selected notices could not be separated correctly. Please try printing them individually.',
            ]);
        }

        return $pdf->stream('nadai-draft.pdf');
    }

    private function location(AllottedPlace $place): string
    {
        if ($place->barangay) {
            return implode(', ', array_filter([
                'Barangay '.$place->barangay->barangay_name,
                $place->barangay->municipality?->municipality_name,
                $place->barangay->municipality?->province?->province_name,
            ]));
        }

        if ($place->municipality) {
            return implode(', ', array_filter([
                $place->municipality->municipality_name,
                $place->municipality->province?->province_name,
            ]));
        }

        return $place->province->province_name;
    }
}
