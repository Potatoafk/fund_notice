<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportExport implements Export, WithMultipleSheets
{
    /**
     * @param  list<list<mixed>>  $summaryRows
     * @param  list<list<mixed>>  $projectRows
     * @param  list<mixed>  $summaryTotals
     * @param  list<mixed>  $projectTotals
     */
    public function __construct(
        private array $summaryRows,
        private array $projectRows,
        private array $summaryTotals,
        private array $projectTotals,
    ) {}

    public function sheets(): array
    {
        return [
            new ReportSheet('Transactions', [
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
            ], $this->summaryRows, $this->summaryTotals),
            new ReportSheet('Projects', [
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
            ], $this->projectRows, $this->projectTotals),
        ];
    }
}
