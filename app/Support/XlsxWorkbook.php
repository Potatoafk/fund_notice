<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Minimal single-purpose XLSX writer (no external dependency).
 */
class XlsxWorkbook
{
    private const HEADER_STYLE = 1;

    private const MONEY_STYLE = 2;

    private const TOTAL_LABEL_STYLE = 3;

    private const TOTAL_MONEY_STYLE = 4;

    /** @var list<array{name: string, columns: list<array{title: string, type: string}>, rows: list<list<mixed>>, totals: ?list<mixed>}> */
    private array $sheets = [];

    /**
     * @param  list<array{title: string, type: 'text'|'integer'|'money'}>  $columns
     * @param  list<list<string|int|null>>  $rows
     * @param  ?list<string|int|null>  $totals  Optional last row, bold.
     */
    public function addSheet(string $name, array $columns, array $rows, ?array $totals = null): static
    {
        $this->sheets[] = [
            'name' => mb_substr(preg_replace('/[\\\\\/?*\[\]:]/', ' ', $name), 0, 31),
            'columns' => $columns,
            'rows' => $rows,
            'totals' => $totals,
        ];

        return $this;
    }

    /**
     * Writes the workbook to a new temporary file and returns its path.
     */
    public function save(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to create the spreadsheet file.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->rootRels());
        $zip->addFromString('xl/workbook.xml', $this->workbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRels());
        $zip->addFromString('xl/styles.xml', $this->styles());

        foreach ($this->sheets as $index => $sheet) {
            $zip->addFromString('xl/worksheets/sheet'.($index + 1).'.xml', $this->worksheet($sheet));
        }

        $zip->close();

        return $path;
    }

    private function head(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    }

    private function contentTypes(): string
    {
        $sheets = '';
        foreach ($this->sheets as $index => $sheet) {
            $sheets .= '<Override PartName="/xl/worksheets/sheet'.($index + 1).'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return $this->head().'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .$sheets.'</Types>';
    }

    private function rootRels(): string
    {
        return $this->head().'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    }

    private function workbook(): string
    {
        $sheets = '';
        foreach ($this->sheets as $index => $sheet) {
            $id = $index + 1;
            $sheets .= '<sheet name="'.$this->escape($sheet['name'])."\" sheetId=\"{$id}\" r:id=\"rId{$id}\"/>";
        }

        return $this->head().'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'.$sheets.'</sheets></workbook>';
    }

    private function workbookRels(): string
    {
        $rels = '';
        foreach ($this->sheets as $index => $sheet) {
            $id = $index + 1;
            $rels .= "<Relationship Id=\"rId{$id}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet{$id}.xml\"/>";
        }
        $styleId = count($this->sheets) + 1;
        $rels .= "<Relationship Id=\"rId{$styleId}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles\" Target=\"styles.xml\"/>";

        return $this->head().'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.$rels.'</Relationships>';
    }

    private function styles(): string
    {
        return $this->head().'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFE5E7EB"/><bgColor indexed="64"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="5">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'<xf numFmtId="4" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="4" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyNumberFormat="1"/>'
            .'</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }

    /**
     * @param  array{columns: list<array{title: string, type: string}>, rows: list<list<mixed>>, totals: ?list<mixed>}  $sheet
     */
    private function worksheet(array $sheet): string
    {
        $columns = $sheet['columns'];
        $xml = $this->head().'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>';
        $xml .= '<cols>';
        foreach ($columns as $index => $column) {
            $number = $index + 1;
            $xml .= "<col min=\"{$number}\" max=\"{$number}\" width=\"".($column['type'] === 'text' ? 22 : 16).'" customWidth="1"/>';
        }
        $xml .= '</cols><sheetData>';

        $xml .= $this->row(1, array_map(
            fn (array $column): array => [$column['title'], 'text', self::HEADER_STYLE],
            $columns,
        ));

        $rowNumber = 2;
        foreach ($sheet['rows'] as $values) {
            $xml .= $this->row($rowNumber++, $this->cells($columns, $values, false));
        }

        if ($sheet['totals'] !== null) {
            $xml .= $this->row($rowNumber, $this->cells($columns, $sheet['totals'], true));
        }

        $lastColumn = $this->columnLetter(count($columns) - 1);

        return $xml.'</sheetData><autoFilter ref="A1:'.$lastColumn.max(1, count($sheet['rows']) + 1).'"/></worksheet>';
    }

    /**
     * @param  list<array{title: string, type: string}>  $columns
     * @param  list<mixed>  $values
     * @return list<array{0: mixed, 1: string, 2: int}>
     */
    private function cells(array $columns, array $values, bool $isTotal): array
    {
        $cells = [];
        foreach ($columns as $index => $column) {
            $type = $column['type'];
            $style = match (true) {
                $type === 'money' && $isTotal => self::TOTAL_MONEY_STYLE,
                $type === 'money' => self::MONEY_STYLE,
                $isTotal => self::TOTAL_LABEL_STYLE,
                default => 0,
            };
            $cells[] = [$values[$index] ?? null, $type, $style];
        }

        return $cells;
    }

    /**
     * @param  list<array{0: mixed, 1: string, 2: int}>  $cells
     */
    private function row(int $number, array $cells): string
    {
        $xml = "<row r=\"{$number}\">";

        foreach ($cells as $index => [$value, $type, $style]) {
            $reference = $this->columnLetter($index).$number;
            $styleAttribute = $style > 0 ? " s=\"{$style}\"" : '';

            if ($value === null || $value === '') {
                continue;
            }

            if ($type !== 'text' && is_numeric($value)) {
                $xml .= "<c r=\"{$reference}\"{$styleAttribute}><v>".$this->escape((string) $value).'</v></c>';

                continue;
            }

            $xml .= "<c r=\"{$reference}\"{$styleAttribute} t=\"inlineStr\"><is><t xml:space=\"preserve\">".$this->escape((string) $value).'</t></is></c>';
        }

        return $xml.'</row>';
    }

    private function columnLetter(int $index): string
    {
        $letters = '';
        for ($number = $index + 1; $number > 0; $number = intdiv($number - 1, 26)) {
            $letters = chr(65 + ($number - 1) % 26).$letters;
        }

        return $letters;
    }

    private function escape(string $value): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value);

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
