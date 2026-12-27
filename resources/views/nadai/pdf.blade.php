<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        /* Reserve room for the fixed footer, whose bottom is 18pt from the page edge. */
        @page { margin: 25pt 72pt 108pt; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; line-height: 1.18; word-wrap: break-word; }
        .notice { page-break-after: always; }
        .notice:last-child { page-break-after: auto; }
        .letterhead { width: 100%; border-collapse: collapse; margin-bottom: 8pt; font-family: DejaVu Serif, serif; text-align: center; }
        .letterhead td { vertical-align: top; }
        .letterhead .logo { width: 70pt; }
        .letterhead .logo img { width: 65pt; height: auto; }
        .letterhead .motto { font-size: 7pt; font-style: italic; white-space: nowrap; }
        .letterhead .office { font-size: 10pt; line-height: 1.2; }
        .letterhead .bureau { font-size: 11pt; font-weight: bold; white-space: nowrap; }
        .original { text-align: right; margin-right: 65pt; }
        p { margin: 0 0 8pt; }
        .recipient { margin: 14pt 0 12pt; }
        .title { text-align: center; margin-bottom: 12pt; }
        .highlight { background-color: #ffff00; }
        .details { border-collapse: collapse; width: 100%; margin-bottom: 8pt; table-layout: fixed; }
        .details td { padding: 0; vertical-align: top; word-wrap: break-word; }
        .details .label { width: 31%; }
        .details .colon { width: 7%; }
        .projects { width: 92%; margin: 0 auto 10pt; border-collapse: collapse; table-layout: fixed; }
        .projects th, .projects td { border: 0.6pt solid black; padding: 1pt 4pt; vertical-align: top; word-wrap: break-word; }
        .projects th { text-align: center; }
        .projects .amount { width: 28%; text-align: right; white-space: nowrap; }
        .projects th.amount { text-align: center; }
        .projects tr { page-break-inside: avoid; }
        .closing { page-break-inside: avoid; }
        .signature { margin-top: 22pt; }
        .note { margin-top: 18pt; width: 63%; font-size: 8pt; }
        .footer { position: fixed; bottom: -90pt; left: 0; right: 0; text-align: center; font-family: DejaVu Serif, serif; font-size: 9pt; }
        .footer .certification { text-align: right; height: 40pt; }
        .footer .certification img { width: 68pt; }
        .footer .address { border-top: 1pt solid black; }
        .qr-placeholder { float: right; width: 70pt; font-size: 7pt; text-align: center; }
    </style>
</head>
<body>
<footer class="footer">
    <div class="certification"><img src="{{ resource_path('views/nadai/certification-marks.png') }}" alt=""></div>
    ISO 9001:2015 Quality Management System<br>
    Certificate No. SCP000233Q
    <div class="address">Government Center, Candahug, Palo, Leyte<br>
        Telephone No. 053-832-2806; email address: region08@treasury.gov.ph
    </div>
</footer>
@foreach ($notices as $notice)
    @php
        $place = $notice['place'];
        $transaction = $place->fundAllocation->receivingTransaction;
        $officialLocation = $place->barangay ?? $place->municipality ?? $place->province;
        $official = $officialLocation?->official_name;
        $official = filled($official) ? $official : 'Not provided';
        $title = $place->barangay ? 'Barangay Chairman' : ($place->municipality ? 'Mayor' : 'Governor');
        $recipientLocation = $place->province ? 'Province of '.$place->province->province_name : $notice['location'];
    @endphp
    <section class="notice">
        <table class="letterhead">
            <tr>
                <td class="logo">
                    <img src="{{ resource_path('views/nadai/treasury-seal.png') }}" alt="">
                    <div class="motto">Funding the Republic</div>
                </td>
                <td class="office">
                    Republic of the Philippines<br>
                    KAGAWARAN NG PANANALAPI<br>
                    <span class="bureau">KAWANIHAN NG INGATANG-YAMAN</span><br>
                    (BUREAU OF THE TREASURY)<br>
                    REGIONAL OFFICE NO. VIII<br>
                    Palo, Leyte
                </td>
                <td class="logo"><img src="{{ resource_path('views/nadai/bagong-pilipinas.png') }}" alt=""></td>
            </tr>
        </table>
        <div class="original">ORIGINAL COPY</div>
        <p>Not provided</p>

        <div class="recipient">
            <strong>{{ $official === 'Not provided' ? $official : 'HON. '.$official }}</strong><br>
            {{ $title }}<br>
            <span class="highlight">{{ $recipientLocation }}</span>
        </div>

        <p class="title"><strong>NOTICE OF AUTHORITY TO DEBIT ACCOUNT ISSUED</strong><br>
            <span class="highlight">Fund {{ $transaction->fundNumber->fund_number }}</span>
        </p>

        <p>Dear <strong>{{ $title }}{{ $official === 'Not provided' ? '' : ' '.$official }}</strong>:</p>

        <p>Please be informed that the amount of <strong class="highlight">{{ \App\Support\Amount::inWords($place->amount) }} (P{{ \App\Support\Amount::formatted($place->amount) }})</strong>, has been credited to your account on the value date indicated hereunder, details as follows:</p>

        <table class="details">
            <tr><td class="label">ADA No. /Value Date</td><td class="colon">:</td><td><strong>Not provided / Not provided</strong></td></tr>
            <tr><td class="label">GSB/Branch</td><td class="colon">:</td><td>{{ $place->bankBranch->bank->bank_name }} {{ $place->bankBranch->branch_name }}</td></tr>
            <tr class="highlight"><td class="label">SARO No. /Date</td><td class="colon">:</td><td><strong>{{ $transaction->saro_number ?: 'Not provided' }} / {{ $transaction->saro_date?->format('d F Y') ?? 'Not provided' }}</strong></td></tr>
            <tr class="highlight"><td class="label">NCA No. /Date</td><td class="colon">:</td><td><strong>{{ $transaction->nca_number ?: 'Not provided' }} / {{ $transaction->nca_date?->format('d F Y') ?? 'Not provided' }}</strong></td></tr>
            <tr><td class="label">Purpose</td><td class="colon">:</td><td>Not provided</td></tr>
        </table>

        <table class="projects">
            <thead><tr><th>PROJECT TITLE</th><th class="amount">AMOUNT</th></tr></thead>
            <tbody>
            @forelse ($place->projects as $project)
                <tr><td>{{ $project->name }}</td><td class="amount"><strong>{{ \App\Support\Amount::formatted($project->amount) }}</strong></td></tr>
            @empty
                <tr><td colspan="2">No projects recorded.</td></tr>
            @endforelse
            @if ($place->projects->isNotEmpty())
                <tr><td style="text-align: right"><strong>TOTAL</strong></td><td class="amount"><strong>{{ \App\Support\Amount::formatted(\App\Support\Amount::fromCents($place->projects->sum(fn ($project) => \App\Support\Amount::toCents($project->amount)))) }}</strong></td></tr>
            @endif
            </tbody>
        </table>

        <div class="closing">
            <p>It is understood that disbursements therefrom shall be subject to existing budgeting, accounting and auditing rules and regulations. For further inquiries, please contact <strong>Rosemarie N. Navora, TOO III – NTA Processor</strong> at <strong>0966-298-2432</strong>.</p>
            <p>Very truly yours,</p>
            <div class="qr-placeholder">QR code<br>Not provided</div>
            <p class="signature"><strong>Not provided</strong><br>Regional Director</p>
            <p class="note">Note: &nbsp;&nbsp; Unauthorized reproduction of this NADAI is not sanctioned by the Bureau of the Treasury</p>
        </div>
    </section>
@endforeach
</body>
</html>
