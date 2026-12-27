<?php

use App\Models\Admin;
use App\Models\AllocationProject;
use App\Models\AllottedPlace;
use App\Models\Barangay;
use App\Models\FundAllocation;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use App\Models\User;
use App\Support\Amount;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Canvas;
use Dompdf\Frame;
use Dompdf\FrameDecorator\Text;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;

uses(RefreshDatabase::class);

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

function nadaiPlaces(): array
{
    $transaction = ReceivingTransaction::factory()->create([
        'release_id' => Release::factory()->create(['release_name' => 'LGSF'])->id,
        'batch_number' => 'BATCH-NADAI',
        'saro_number' => 'SARO-123',
        'saro_date' => '2026-01-02',
        'nca_number' => 'NCA-456',
        'nca_date' => '2026-01-03',
    ]);
    $allocation = FundAllocation::factory()->create([
        'receiving_transaction_id' => $transaction->id,
        'bank_id' => $transaction->bank_id,
        'allocation_level_id' => null,
        'total_given_amount' => '300.00',
    ]);
    $province = Province::factory()->create(['province_name' => 'Cebu', 'governor_name' => 'Governor Example']);
    $municipality = Municipality::factory()->create(['province_id' => $province->id, 'municipality_name' => 'Carcar']);
    $barangay = Barangay::factory()->create(['municipality_id' => $municipality->id, 'barangay_name' => 'Poblacion', 'chairman_name' => 'Chairperson Example']);
    $first = AllottedPlace::factory()->create([
        'fund_allocation_id' => $allocation->id,
        'province_id' => $province->id,
        'amount' => '100.00',
    ]);
    $second = AllottedPlace::factory()->create([
        'fund_allocation_id' => $allocation->id,
        'province_id' => null,
        'barangay_id' => $barangay->id,
        'amount' => '200.00',
    ]);
    AllocationProject::factory()->create(['allotted_place_id' => $first->id, 'name' => 'Province road', 'amount' => '100.00']);
    AllocationProject::factory()->create(['allotted_place_id' => $second->id, 'name' => 'Barangay bridge', 'amount' => '200.00']);

    return [$transaction, $first, $second];
}

test('notice amounts use exact centavos and singular currency names', function (string $amount, string $formatted, string $words) {
    expect(Amount::formatted($amount))->toBe($formatted)
        ->and(Amount::inWords($amount))->toBe($words);
})->with([
    ['0.01', '0.01', 'Zero Pesos And One Centavo Only'],
    ['1.01', '1.01', 'One Peso And One Centavo Only'],
    ['1000000.10', '1,000,000.10', 'One Million Pesos And Ten Centavos Only'],
]);

test('users can view saved places to select for printing', function () {
    [$transaction, $first, $second] = nadaiPlaces();

    $this->actingAs(User::factory()->create())
        ->get(route('nadai.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('nadai/index')
            ->has('places.data', 2)
            ->where('places.data.0.id', $second->id)
            ->where('places.data.0.place', 'Barangay Poblacion, Carcar, Cebu')
            ->where('places.data.0.amount', '200.00')
            ->where('places.data.1.id', $first->id)
            ->where('places.data.1.transaction_id', $transaction->id));
});

test('selected places produce separate draft pages with their own allocation details', function () {
    [, $first, $second] = nadaiPlaces();
    $notices = null;
    View::composer('nadai.pdf', function ($view) use (&$notices): void {
        $notices = $view->getData()['notices'];
    });

    $response = $this->actingAs(User::factory()->create())
        ->postJson(route('nadai.print'), ['ids' => [$first->id, $second->id]])
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    expect($response->getContent())->toStartWith('%PDF-')
        ->and(preg_match_all('/\/Type\s*\/Page\b/', $response->getContent()))->toBe(2);

    preg_match_all('/\/MediaBox\s*\[\s*0(?:\.0+)?\s+0(?:\.0+)?\s+([\d.]+)\s+([\d.]+)\s*\]/', $response->getContent(), $pageSizes, PREG_SET_ORDER);
    expect($pageSizes)->not->toBeEmpty();
    foreach ($pageSizes as $pageSize) {
        expect((float) $pageSize[1])->toBeGreaterThan(595.2)->toBeLessThan(595.4)
            ->and((float) $pageSize[2])->toBeGreaterThan(841.8)->toBeLessThan(842.0);
    }

    $html = view('nadai.pdf', ['notices' => $notices])->render();
    $sections = explode('<section class="notice">', $html);
    expect($sections)->toHaveCount(3)
        ->and($sections[1])->toContain('Barangay Poblacion, Carcar, Cebu', 'Chairperson Example', 'Barangay bridge', '200.00', '02 January 2026', '03 January 2026', 'NOTICE OF AUTHORITY TO DEBIT ACCOUNT ISSUED', 'class="highlight"', 'Not provided')
        ->not->toContain('Province road')
        ->and($sections[2])->toContain('Cebu', 'Governor Example', 'Province road', '100.00')
        ->not->toContain('Barangay bridge');

    $single = $this->postJson(route('nadai.print'), ['ids' => [$first->id]])
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
    expect(preg_match_all('/\/Type\s*\/Page\b/', $single->getContent()))->toBe(1)
        ->and($notices)->toHaveCount(1)
        ->and($notices[0]['place']->id)->toBe($first->id);
});

test('notices show municipality details, missing values, and exact amounts without inventing projects', function () {
    [$transaction, $first] = nadaiPlaces();
    $transaction->update(['saro_date' => null, 'nca_date' => null]);
    $municipality = Municipality::factory()->create([
        'allocation_level_id' => $first->province->allocation_level_id,
        'province_id' => $first->province_id,
        'municipality_name' => 'Argao',
        'mayor_name' => null,
    ]);
    $place = AllottedPlace::factory()->create([
        'fund_allocation_id' => $first->fund_allocation_id,
        'province_id' => null,
        'municipality_id' => $municipality->id,
        'barangay_id' => null,
        'amount' => '1234.05',
    ]);
    $notices = null;
    View::composer('nadai.pdf', function ($view) use (&$notices): void {
        $notices = $view->getData()['notices'];
    });

    $this->actingAs(User::factory()->create())
        ->postJson(route('nadai.print'), ['ids' => [$place->id]])
        ->assertOk();

    $html = view('nadai.pdf', ['notices' => $notices])->render();
    expect($html)->toContain(
        'Argao, Cebu',
        'Mayor',
        'One Thousand Two Hundred Thirty-Four Pesos And Five Centavos Only (P1,234.05)',
        'SARO-123 / Not provided',
        'NCA-456 / Not provided',
        'No projects recorded.',
        'QR code<br>Not provided',
    )->not->toContain('Province road', '<strong>TOTAL</strong>');
});

test('notices use the structured official name for each location level', function () {
    [, $first, $second] = nadaiPlaces();
    $first->province->update([
        'official_first_name' => 'Ana Maria',
        'official_middle_initial' => 'B.',
        'official_last_name' => 'De la Cruz',
        'official_suffix' => 'Jr.',
    ]);
    $municipality = $second->barangay->municipality;
    $municipality->update([
        'official_first_name' => 'Mayor First',
        'official_last_name' => 'Mayor Last',
    ]);
    $second->barangay->update([
        'official_first_name' => 'Chair First',
        'official_last_name' => 'Chair Last',
    ]);
    $municipalityPlace = AllottedPlace::factory()->create([
        'fund_allocation_id' => $first->fund_allocation_id,
        'province_id' => null,
        'municipality_id' => $municipality->id,
        'barangay_id' => null,
    ]);
    $notices = null;
    View::composer('nadai.pdf', function ($view) use (&$notices): void {
        $notices = $view->getData()['notices'];
    });

    $this->actingAs(User::factory()->create())
        ->postJson(route('nadai.print'), ['ids' => [$first->id, $second->id, $municipalityPlace->id]])
        ->assertOk();

    $sections = explode('<section class="notice">', view('nadai.pdf', ['notices' => $notices])->render());
    expect($sections)->toHaveCount(4)
        ->and($sections[1])->toContain('Mayor First Mayor Last')->not->toContain('Chair First Chair Last')
        ->and($sections[2])->toContain('Chair First Chair Last')->not->toContain('Ana Maria B. De la Cruz Jr.')
        ->and($sections[3])->toContain('Ana Maria B. De la Cruz Jr.')->not->toContain('Governor Example');
});

test('printing requires an authenticated user and valid unique selections', function () {
    [, $first] = nadaiPlaces();
    $this->get(route('nadai.index'))->assertRedirect(route('login'));
    $this->post(route('nadai.print'), ['ids' => [$first->id]])->assertRedirect(route('login'));
    $this->actingAs(Admin::factory()->create(), 'admin')
        ->get(route('nadai.index'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create(), 'web')
        ->postJson(route('nadai.print'), ['ids' => []])->assertUnprocessable()->assertJsonValidationErrors('ids');
    $this->postJson(route('nadai.print'), ['ids' => [$first->id, $first->id]])->assertUnprocessable()->assertJsonValidationErrors('ids.0');
    $this->postJson(route('nadai.print'), ['ids' => [999999]])->assertUnprocessable()->assertJsonValidationErrors('ids.0');
    $this->postJson(route('nadai.print'), ['ids' => range(1, 51)])->assertUnprocessable()->assertJsonValidationErrors('ids');
});

test('a two-page notice can be printed alongside a one-page notice', function (bool $longNoticeFirst) {
    [, $first, $second] = nadaiPlaces();
    AllocationProject::factory()->count(32)->create([
        'allotted_place_id' => $longNoticeFirst ? $second->id : $first->id,
        'name' => 'Additional road project',
        'amount' => '1.00',
    ]);

    $response = $this->actingAs(User::factory()->create())
        ->postJson(route('nadai.print'), ['ids' => [$first->id, $second->id]])
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    expect(preg_match_all('/\/Type\s*\/Page\b/', $response->getContent()))->toBe(3);
})->with([true, false]);

test('the footer stays at the bottom of every page without overlapping projects', function () {
    [, $first, $second] = nadaiPlaces();
    AllocationProject::factory()->count(32)->create([
        'allotted_place_id' => $second->id,
        'name' => 'Additional road project',
        'amount' => '1.00',
    ]);
    $notices = null;
    View::composer('nadai.pdf', function ($view) use (&$notices): void {
        $notices = $view->getData()['notices'];
    });

    $this->actingAs(User::factory()->create())
        ->postJson(route('nadai.print'), ['ids' => [$first->id, $second->id]])
        ->assertOk();

    $pdf = Pdf::loadView('nadai.pdf', ['notices' => $notices])->setPaper('a4');
    $certificates = [];
    $logos = [];
    $bodyBottoms = [];
    $projectPages = [];
    $pdf->getDomPDF()->setCallbacks([[
        'event' => 'end_frame',
        'f' => function (Frame $frame, Canvas $canvas) use (&$certificates, &$logos, &$bodyBottoms, &$projectPages): void {
            $page = $canvas->get_page_number();
            $node = $frame->get_node();
            if ($node instanceof DOMElement && $node->tagName === 'img' && str_ends_with($node->getAttribute('src'), 'certification-marks.png')) {
                $logos[$page] = $frame->get_position('y');
            }
            if (! $frame instanceof Text || trim($frame->get_text()) === '') {
                return;
            }
            if (str_contains($frame->get_text(), 'Certificate No. SCP000233Q')) {
                $certificates[$page] = $frame->get_position('y');
            }
            if (str_contains($frame->get_text(), 'Additional road project')) {
                $projectPages[$page] = true;
            }
            for ($parent = $node->parentNode; $parent; $parent = $parent->parentNode) {
                if ($parent instanceof DOMElement && $parent->tagName === 'footer') {
                    return;
                }
            }
            $bottom = $frame->get_position('y') + $frame->get_margin_height();
            $bodyBottoms[$page] = max($bodyBottoms[$page] ?? 0, $bottom);
        },
    ]]);
    try {
        $pdf->render();
    } finally {
        $pdf->getDomPDF()->setCallbacks([]);
    }

    expect(array_keys($certificates))->toBe([1, 2, 3])
        ->and(array_keys($logos))->toBe([1, 2, 3])
        ->and(array_keys($bodyBottoms))->toBe([1, 2, 3])
        ->and(array_keys($projectPages))->toBe([1, 2]);
    foreach ($certificates as $page => $position) {
        expect($position)->toBeGreaterThan(780.0)->toBeLessThan(800.0)
            ->and($position)->toBe($certificates[1])
            ->and($bodyBottoms[$page])->toBeLessThan($logos[$page]);
    }
});

test('a notice exceeding two pages returns a clear error', function () {
    [, $first] = nadaiPlaces();
    AllocationProject::factory()->count(80)->create([
        'allotted_place_id' => $first->id,
        'name' => 'A lengthy project description',
    ]);

    $this->actingAs(User::factory()->create())
        ->postJson(route('nadai.print'), ['ids' => [$first->id]])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('ids')
        ->assertJsonPath('errors.ids.0', 'The notice for Cebu exceeds two pages. Review its project descriptions.');
});
