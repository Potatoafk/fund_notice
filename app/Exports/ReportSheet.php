<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithFreezePane;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportSheet extends DefaultValueBinder implements FromArray, WithColumnFormatting, WithColumnWidths, WithCustomValueBinder, WithFreezePane, WithHeadings, WithStrictNullComparison, WithStyles, WithTitle
{
    /**
     * @param  list<array{title: string, type: 'text'|'integer'|'money'}>  $columns
     * @param  list<list<mixed>>  $rows
     * @param  list<mixed>  $totals
     */
    public function __construct(
        private string $name,
        private array $columns,
        private array $rows,
        private array $totals,
    ) {}

    public function title(): string
    {
        return $this->name;
    }

    public function headings(): array
    {
        return array_column($this->columns, 'title');
    }

    public function array(): array
    {
        return [...$this->rows, $this->totals];
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        $column = Coordinate::columnIndexFromString($cell->getColumn()) - 1;

        if ($value !== null && $value !== '') {
            if ($cell->getRow() !== 1 && $this->columns[$column]['type'] !== 'text' && is_numeric($value)) {
                $cell->setValueExplicit((float) $value, DataType::TYPE_NUMERIC);
            } else {
                $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            }

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function freezePane(): string
    {
        return 'A2';
    }

    public function columnWidths(): array
    {
        $widths = [];
        foreach ($this->columns as $index => $column) {
            $widths[Coordinate::stringFromColumnIndex($index + 1)] = $column['type'] === 'text' ? 22 : 16;
        }

        return $widths;
    }

    public function columnFormats(): array
    {
        $formats = [];
        foreach ($this->columns as $index => $column) {
            if ($column['type'] === 'money') {
                $formats[Coordinate::stringFromColumnIndex($index + 1)] = '#,##0.00';
            }
        }

        return $formats;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastColumn = Coordinate::stringFromColumnIndex(count($this->columns));
        $sheet->setAutoFilter('A1:'.$lastColumn.(count($this->rows) + 1));

        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E5E7EB']],
            ],
            count($this->rows) + 2 => ['font' => ['bold' => true]],
        ];
    }
}
