import { useMemo, useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Download, Search } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { downloadReport } from '@/lib/download-report';
import { sumAmounts } from '@/lib/report-filters';
import { dashboard } from '@/routes';
import { index } from '@/routes/reports';

type ProjectRow = {
    id: string;
    level: string;
    province: string | null;
    municipality: string | null;
    barangay: string | null;
    bank_branch: string | null;
    place_amount: string;
    project_name: string | null;
    amount: string | null;
};

type Props = {
    transaction: {
        id: number;
        batch_number: string | null;
        transaction_date: string | null;
        release_name: string;
        release_type: string | null;
        fund_number: string;
        saro_number: string | null;
        nca_number: string | null;
        status: string;
        bank_name: string;
    };
    projects: ProjectRow[];
};

const currency = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

const money = (value: string | null) =>
    value === null ? '—' : currency.format(Number(value));

export default function ReportShow({ transaction, projects }: Props) {
    const [search, setSearch] = useState('');
    const [exporting, setExporting] = useState(false);
    const [exportError, setExportError] = useState<string | null>(null);
    const title = transaction.batch_number
        ? `Batch ${transaction.batch_number}`
        : `Transaction #${transaction.id}`;

    const filtered = useMemo(() => {
        const query = search.trim().toLowerCase();

        return projects.filter(
            (row) =>
                query === '' ||
                [
                    row.level,
                    row.province,
                    row.municipality,
                    row.barangay,
                    row.bank_branch,
                    row.project_name,
                ].some((value) => value?.toLowerCase().includes(query)),
        );
    }, [projects, search]);

    const exportTransaction = async () => {
        setExporting(true);
        setExportError(null);

        try {
            await downloadReport([transaction.id]);
        } catch (error) {
            setExportError(
                error instanceof Error ? error.message : 'Export failed.',
            );
        } finally {
            setExporting(false);
        }
    };

    const details = [
        [
            'Release',
            transaction.release_type
                ? `${transaction.release_name} / ${transaction.release_type}`
                : transaction.release_name,
        ],
        ['Fund no.', transaction.fund_number],
        ['Bank', transaction.bank_name],
        ['Status', transaction.status],
        ['SARO', transaction.saro_number ?? '—'],
        ['NCA', transaction.nca_number ?? '—'],
        ['Date', transaction.transaction_date ?? '—'],
    ];

    return (
        <>
            <Head title={`${title} projects`} />
            <div className="flex flex-col gap-6 p-4 md:p-8">
                <header>
                    <Button asChild variant="ghost" size="sm" className="-ml-2">
                        <Link href={index()}>
                            <ArrowLeft aria-hidden="true" />
                            Back to reports
                        </Link>
                    </Button>
                    <div className="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <h1 className="text-3xl font-semibold tracking-tight">
                            {title} projects
                        </h1>
                        <Button
                            type="button"
                            onClick={exportTransaction}
                            disabled={exporting}
                        >
                            <Download aria-hidden="true" />
                            {exporting ? 'Exporting…' : 'Export to Excel'}
                        </Button>
                    </div>
                    {exportError && (
                        <p
                            role="alert"
                            className="mt-2 text-sm text-destructive"
                        >
                            {exportError}
                        </p>
                    )}
                    <dl className="mt-4 grid gap-x-6 gap-y-3 rounded-xl border bg-card p-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                        {details.map(([label, value]) => (
                            <div key={label} className="min-w-0">
                                <dt className="text-muted-foreground">
                                    {label}
                                </dt>
                                <dd className="mt-1 font-medium break-words">
                                    {value}
                                </dd>
                            </div>
                        ))}
                    </dl>
                </header>

                <section aria-label="Filter projects" className="space-y-4">
                    <div className="max-w-sm space-y-2">
                        <Label htmlFor="project-search">Search</Label>
                        <div className="relative">
                            <Search
                                className="pointer-events-none absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-muted-foreground"
                                aria-hidden="true"
                            />
                            <Input
                                id="project-search"
                                type="search"
                                placeholder="Project, place or branch…"
                                className="bg-background pl-9"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                            />
                        </div>
                    </div>
                    <p
                        className="text-sm text-muted-foreground"
                        aria-live="polite"
                    >
                        Showing {filtered.length} of {projects.length} row
                        {projects.length !== 1 ? 's' : ''}.
                    </p>

                    {filtered.length === 0 ? (
                        <p className="rounded-xl border border-dashed p-6 text-sm text-muted-foreground">
                            No projects match your search.
                        </p>
                    ) : (
                        <div className="overflow-x-auto rounded-xl border bg-card shadow-xs">
                            <table className="w-full min-w-max text-left text-sm">
                                <thead className="bg-muted text-xs text-muted-foreground uppercase">
                                    <tr>
                                        {[
                                            'Level',
                                            'Province',
                                            'Municipality',
                                            'Barangay',
                                            'Branch',
                                            'Place amount',
                                            'Project',
                                            'Project amount',
                                        ].map((header) => (
                                            <th
                                                key={header}
                                                scope="col"
                                                className={`px-3 py-2.5 font-medium whitespace-nowrap ${header.endsWith('amount') ? 'text-right' : ''}`}
                                            >
                                                {header}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody className="divide-y">
                                    {filtered.map((row) => (
                                        <tr key={row.id}>
                                            <td className="px-3 py-2.5">
                                                {row.level}
                                            </td>
                                            <td className="px-3 py-2.5">
                                                {row.province ?? '—'}
                                            </td>
                                            <td className="px-3 py-2.5">
                                                {row.municipality ?? '—'}
                                            </td>
                                            <td className="px-3 py-2.5">
                                                {row.barangay ?? '—'}
                                            </td>
                                            <td className="px-3 py-2.5">
                                                {row.bank_branch ?? '—'}
                                            </td>
                                            <td className="px-3 py-2.5 text-right tabular-nums">
                                                {money(row.place_amount)}
                                            </td>
                                            <td className="px-3 py-2.5">
                                                {row.project_name ?? (
                                                    <span className="text-muted-foreground">
                                                        No projects
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-3 py-2.5 text-right tabular-nums">
                                                {money(row.amount)}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                                <tfoot>
                                    <tr className="border-t bg-muted/50 font-semibold">
                                        <td
                                            colSpan={7}
                                            className="px-3 py-2.5 text-right"
                                        >
                                            Projects total
                                        </td>
                                        <td className="px-3 py-2.5 text-right tabular-nums">
                                            {currency.format(
                                                sumAmounts(
                                                    filtered.flatMap((row) =>
                                                        row.amount === null
                                                            ? []
                                                            : [row.amount],
                                                    ),
                                                ),
                                            )}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

ReportShow.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Reports', href: index() },
        { title: 'Projects', href: index() },
    ],
};
