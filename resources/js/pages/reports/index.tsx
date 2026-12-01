import { useMemo, useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { Download, Eye, FileSpreadsheet, Search } from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { downloadReport } from '@/lib/download-report';
import {
    emptyReportFilters,
    matchesReportFilters,
    reportSelectKeys,
    sumAmounts,
    type ReportFilters,
    type ReportRow,
    type ReportSelectKey,
} from '@/lib/report-filters';
import { dashboard } from '@/routes';
import { index, show } from '@/routes/reports';

type Props = {
    rows: ReportRow[];
};

const currency = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

const selectLabels: Record<ReportSelectKey, string> = {
    release_name: 'Release',
    status: 'Status',
    bank_name: 'Release bank',
};

const selectClass =
    'border-input focus-visible:border-ring focus-visible:ring-ring/50 flex h-9 w-full rounded-md border bg-background px-3 py-1 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm';

const columns: {
    header: string;
    align?: 'right';
    cell: (row: ReportRow, linkProjects: boolean) => React.ReactNode;
}[] = [
    { header: 'Date', cell: (row) => row.transaction_date ?? '—' },
    { header: 'Batch', cell: (row) => row.batch_number ?? '—' },
    {
        header: 'Release',
        cell: (row) =>
            row.release_type
                ? `${row.release_name} / ${row.release_type}`
                : row.release_name,
    },
    { header: 'Fund no.', cell: (row) => row.fund_number },
    { header: 'SARO', cell: (row) => row.saro_number ?? '—' },
    { header: 'NCA', cell: (row) => row.nca_number ?? '—' },
    { header: 'Status', cell: (row) => row.status },
    { header: 'Bank', cell: (row) => row.bank_name },
    { header: 'Places', align: 'right', cell: (row) => row.place_count },
    {
        header: 'Projects',
        align: 'right',
        cell: (row, linkProjects) => {
            const label = `${row.project_count} ${row.project_count === 1 ? 'project' : 'projects'}`;

            return linkProjects && row.project_count > 0 ? (
                <Link
                    href={show(row.id)}
                    className="font-medium text-primary underline-offset-4 hover:underline"
                >
                    {label}
                </Link>
            ) : (
                label
            );
        },
    },
    {
        header: 'Amount',
        align: 'right',
        cell: (row) => currency.format(Number(row.allocated_amount)),
    },
];

function ReportTable({
    rows,
    linkProjects,
}: {
    rows: ReportRow[];
    linkProjects: boolean;
}) {
    return (
        <table className="w-full min-w-max text-left text-sm">
            <thead className="sticky top-0 bg-muted text-xs text-muted-foreground uppercase">
                <tr>
                    {columns.map((column) => (
                        <th
                            key={column.header}
                            scope="col"
                            className={`px-3 py-2.5 font-medium whitespace-nowrap ${column.align === 'right' ? 'text-right' : ''}`}
                        >
                            {column.header}
                        </th>
                    ))}
                </tr>
            </thead>
            <tbody className="divide-y">
                {rows.map((row) => (
                    <tr key={row.id}>
                        {columns.map((column) => (
                            <td
                                key={column.header}
                                className={`px-3 py-2.5 whitespace-nowrap ${column.align === 'right' ? 'text-right tabular-nums' : ''}`}
                            >
                                {column.cell(row, linkProjects)}
                            </td>
                        ))}
                    </tr>
                ))}
            </tbody>
            <tfoot>
                <tr className="border-t bg-muted/50 font-semibold">
                    <td
                        colSpan={columns.length - 1}
                        className="px-3 py-2.5 text-right"
                    >
                        Total
                    </td>
                    <td className="px-3 py-2.5 text-right tabular-nums">
                        {currency.format(
                            sumAmounts(rows.map((row) => row.allocated_amount)),
                        )}
                    </td>
                </tr>
            </tfoot>
        </table>
    );
}

export default function ReportsIndex({ rows }: Props) {
    const [filters, setFilters] = useState<ReportFilters>(emptyReportFilters);
    const [previewOpen, setPreviewOpen] = useState(false);
    const [exporting, setExporting] = useState(false);
    const [exportError, setExportError] = useState<string | null>(null);

    const options = useMemo(
        () =>
            Object.fromEntries(
                reportSelectKeys.map((key) => [
                    key,
                    [...new Set(rows.map((row) => row[key]))].sort((a, b) =>
                        a.localeCompare(b),
                    ),
                ]),
            ) as Record<ReportSelectKey, string[]>,
        [rows],
    );

    const filtered = useMemo(
        () => rows.filter((row) => matchesReportFilters(row, filters)),
        [rows, filters],
    );
    const filteredTotal = currency.format(
        sumAmounts(filtered.map((row) => row.allocated_amount)),
    );

    const exportFiltered = async () => {
        setExporting(true);
        setExportError(null);

        try {
            await downloadReport(filtered.map((row) => row.id));
        } catch (error) {
            setExportError(
                error instanceof Error ? error.message : 'Export failed.',
            );
        } finally {
            setExporting(false);
        }
    };

    const hasFilters = Object.values(filters).some((value) => value !== '');
    const update = (key: keyof ReportFilters, value: string) =>
        setFilters((current) => ({ ...current, [key]: value }));

    return (
        <>
            <Head title="Reports" />
            <div className="flex flex-col gap-6 p-4 md:p-8">
                <header className="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p className="text-sm font-medium text-muted-foreground">
                            Fund workspace
                        </p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                            Reports
                        </h1>
                        <p className="mt-2 max-w-2xl text-muted-foreground">
                            One row per allocated transaction. Open a
                            transaction's projects to see them listed by place.
                        </p>
                    </div>
                    <Button
                        type="button"
                        onClick={() => setPreviewOpen(true)}
                        disabled={filtered.length === 0}
                    >
                        <Eye aria-hidden="true" />
                        Preview report
                    </Button>
                </header>

                <section
                    aria-label="Filter report"
                    className="rounded-xl border bg-card p-4"
                >
                    <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="report-search">Search</Label>
                            <div className="relative">
                                <Search
                                    className="pointer-events-none absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-muted-foreground"
                                    aria-hidden="true"
                                />
                                <Input
                                    id="report-search"
                                    type="search"
                                    placeholder="Batch, fund, SARO, NCA…"
                                    className="bg-background pl-9"
                                    value={filters.search}
                                    onChange={(e) =>
                                        update('search', e.target.value)
                                    }
                                />
                            </div>
                        </div>
                        {reportSelectKeys.map((key) => (
                            <div key={key} className="min-w-0 space-y-2">
                                <Label htmlFor={`report-${key}`}>
                                    {selectLabels[key]}
                                </Label>
                                <select
                                    id={`report-${key}`}
                                    className={selectClass}
                                    value={filters[key]}
                                    onChange={(e) =>
                                        update(key, e.target.value)
                                    }
                                >
                                    <option value="">
                                        All {selectLabels[key].toLowerCase()}
                                    </option>
                                    {options[key].map((value) => (
                                        <option key={value} value={value}>
                                            {value}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        ))}
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="report-date-from">Date from</Label>
                            <Input
                                id="report-date-from"
                                type="date"
                                className="bg-background"
                                value={filters.dateFrom}
                                max={filters.dateTo || undefined}
                                onChange={(e) =>
                                    update('dateFrom', e.target.value)
                                }
                            />
                        </div>
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="report-date-to">Date to</Label>
                            <Input
                                id="report-date-to"
                                type="date"
                                className="bg-background"
                                value={filters.dateTo}
                                min={filters.dateFrom || undefined}
                                onChange={(e) =>
                                    update('dateTo', e.target.value)
                                }
                            />
                        </div>
                    </div>
                    <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <p
                            className="text-sm text-muted-foreground"
                            aria-live="polite"
                        >
                            Showing {filtered.length} of {rows.length}{' '}
                            transaction{rows.length !== 1 ? 's' : ''}.
                        </p>
                        {hasFilters && (
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                onClick={() => setFilters(emptyReportFilters)}
                            >
                                Clear filters
                            </Button>
                        )}
                    </div>
                </section>

                {rows.length === 0 ? (
                    <div className="rounded-xl border border-dashed bg-card p-6">
                        <h2 className="font-semibold">
                            No saved allocations yet
                        </h2>
                        <p className="mt-2 text-sm text-muted-foreground">
                            Rows appear here once an allocation is saved.
                        </p>
                    </div>
                ) : filtered.length === 0 ? (
                    <p className="rounded-xl border border-dashed p-6 text-sm text-muted-foreground">
                        No transactions match the current filters.
                    </p>
                ) : (
                    <div className="overflow-x-auto rounded-xl border bg-card shadow-xs">
                        <ReportTable rows={filtered} linkProjects />
                    </div>
                )}
            </div>

            <Dialog
                open={previewOpen}
                onOpenChange={(open) => {
                    setPreviewOpen(open);
                    setExportError(null);
                }}
            >
                <DialogContent className="flex max-h-[90vh] flex-col sm:max-w-6xl">
                    <DialogHeader>
                        <DialogTitle className="flex items-center gap-2">
                            <FileSpreadsheet
                                className="size-5"
                                aria-hidden="true"
                            />
                            Report preview
                        </DialogTitle>
                        <DialogDescription>
                            {filtered.length} transaction
                            {filtered.length !== 1 ? 's' : ''} will be included
                            in the export, totaling {filteredTotal}.
                        </DialogDescription>
                    </DialogHeader>
                    <div className="min-h-0 flex-1 overflow-auto rounded-lg border">
                        <ReportTable rows={filtered} linkProjects={false} />
                    </div>
                    {exportError && (
                        <p role="alert" className="text-sm text-destructive">
                            {exportError}
                        </p>
                    )}
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setPreviewOpen(false)}
                        >
                            Close
                        </Button>
                        <Button
                            type="button"
                            onClick={exportFiltered}
                            disabled={exporting}
                        >
                            <Download aria-hidden="true" />
                            {exporting ? 'Exporting…' : 'Export to Excel'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}

ReportsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Reports', href: index() },
    ],
};
