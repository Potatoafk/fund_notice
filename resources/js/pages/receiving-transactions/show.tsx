import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    CheckCircle2,
    FileText,
    Landmark,
    Calendar,
    Banknote,
    Layers,
} from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { show as releaseShow } from '@/routes/releases';
import { types as lgsfTypes } from '@/routes/releases/lgsf';
import { create as createAllocation } from '@/routes/receiving-transactions/allocations';

type TransactionDetails = {
    id: number;
    batch_number: string | null;
    fund_number: string;
    release_name: string;
    release_type: string | null;
    requires_allocation: boolean;
    saro_number: string | null;
    nca_number: string | null;
    total_amount: number;
    bank_name: string;
    transaction_date: string | null;
    status: string;
    created_at: string | null;
};

type Props = {
    transaction: TransactionDetails;
    allocations: {
        id: number;
        total: string;
        places: {
            id: number;
            name: string | null;
            level: string;
            branch: string;
            amount: string;
            projects: { id: number; name: string; amount: string }[];
        }[];
    }[];
};

export default function ReceivingTransactionShow({
    transaction,
    allocations,
}: Props) {
    const formattedAmount = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
    }).format(transaction.total_amount);

    return (
        <>
            <Head
                title={`Transaction #${transaction.batch_number || transaction.id}`}
            />

            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <Link
                        href="/user/dashboard"
                        className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        Back to dashboard
                    </Link>

                    <div className="mt-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div className="flex items-center gap-3">
                                <h1 className="text-3xl font-semibold tracking-tight">
                                    {transaction.batch_number
                                        ? `Batch ${transaction.batch_number}`
                                        : `Transaction #${transaction.id}`}
                                </h1>
                                <Badge
                                    variant="secondary"
                                    className="text-xs uppercase"
                                >
                                    {transaction.status}
                                </Badge>
                            </div>
                            <p className="mt-1 text-sm text-muted-foreground">
                                {transaction.release_name}{' '}
                                {transaction.release_type
                                    ? `(${transaction.release_type})`
                                    : ''}{' '}
                                — Recorded on {transaction.created_at}
                            </p>
                        </div>

                        <div className="flex items-center gap-3">
                            <Link
                                href={
                                    transaction.requires_allocation
                                        ? lgsfTypes()
                                        : releaseShow(
                                              transaction.release_name.toLowerCase(),
                                          )
                                }
                            >
                                <Button variant="outline">
                                    New Notice Form
                                </Button>
                            </Link>
                        </div>
                    </div>
                </div>

                <div className="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-emerald-800 dark:text-emerald-200">
                    <div className="flex items-center gap-3">
                        <CheckCircle2 className="size-5 shrink-0" />
                        <div>
                            <p className="text-sm font-medium">
                                Fund transaction saved successfully
                            </p>
                            <p className="text-xs text-muted-foreground">
                                {transaction.requires_allocation
                                    ? 'The fund notice has been registered. You can now review the details or proceed to LGU allocation.'
                                    : 'The fund notice has been registered without LGU or project allocation.'}
                            </p>
                        </div>
                    </div>
                </div>

                {/* Details Grid */}
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div className="rounded-xl border border-border bg-card p-6 shadow-xs">
                        <div className="flex items-center gap-2 text-muted-foreground">
                            <Banknote className="size-4 text-primary" />
                            <span className="text-xs font-medium tracking-wider uppercase">
                                Total Fund Amount
                            </span>
                        </div>
                        <p className="mt-3 text-2xl font-bold text-foreground">
                            {formattedAmount}
                        </p>
                    </div>

                    <div className="rounded-xl border border-border bg-card p-6 shadow-xs">
                        <div className="flex items-center gap-2 text-muted-foreground">
                            <Layers className="size-4 text-primary" />
                            <span className="text-xs font-medium tracking-wider uppercase">
                                Fund Number
                            </span>
                        </div>
                        <p className="mt-3 text-2xl font-bold text-foreground">
                            {transaction.fund_number}
                        </p>
                    </div>

                    <div className="rounded-xl border border-border bg-card p-6 shadow-xs">
                        <div className="flex items-center gap-2 text-muted-foreground">
                            <Landmark className="size-4 text-primary" />
                            <span className="text-xs font-medium tracking-wider uppercase">
                                Bank
                            </span>
                        </div>
                        <p className="mt-3 text-2xl font-bold text-foreground">
                            {transaction.bank_name}
                        </p>
                    </div>
                </div>

                {/* Document & Reference Numbers */}
                <div className="rounded-xl border border-border bg-card p-6 shadow-xs">
                    <h2 className="text-lg font-semibold">
                        Reference & Allotment Details
                    </h2>
                    <div className="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <span className="text-xs text-muted-foreground">
                                Batch Number
                            </span>
                            <p className="mt-1 font-medium">
                                {transaction.batch_number || 'N/A'}
                            </p>
                        </div>

                        <div>
                            <span className="text-xs text-muted-foreground">
                                SARO Number
                            </span>
                            <p className="mt-1 font-mono text-sm font-medium">
                                {transaction.saro_number || 'None'}
                            </p>
                        </div>

                        <div>
                            <span className="text-xs text-muted-foreground">
                                NCA Number
                            </span>
                            <p className="mt-1 font-mono text-sm font-medium">
                                {transaction.nca_number || 'None'}
                            </p>
                        </div>

                        <div>
                            <span className="text-xs text-muted-foreground">
                                Transaction Date
                            </span>
                            <p className="mt-1 flex items-center gap-1.5 font-medium">
                                <Calendar className="size-4 text-muted-foreground" />
                                {transaction.transaction_date || 'N/A'}
                            </p>
                        </div>
                    </div>
                </div>

                {allocations.length > 0 && (
                    <section className="space-y-4 rounded-xl border border-border bg-card p-6">
                        <h2 className="text-lg font-semibold">
                            Saved allocations
                        </h2>
                        {allocations.map((allocation) => (
                            <div
                                key={allocation.id}
                                className="space-y-3 border-t pt-4"
                            >
                                <h3 className="font-medium">
                                    Allocation #{allocation.id} · PHP{' '}
                                    {allocation.total}
                                </h3>
                                {allocation.places.length === 0 && (
                                    <p className="text-sm text-muted-foreground">
                                        No places recorded for this allocation.
                                    </p>
                                )}
                                {allocation.places.map((place) => (
                                    <div
                                        key={place.id}
                                        className="rounded-lg border p-4 text-sm"
                                    >
                                        <p className="font-medium">
                                            {place.level}: {place.name} · PHP{' '}
                                            {place.amount}
                                        </p>
                                        <p className="text-muted-foreground">
                                            {transaction.bank_name} —{' '}
                                            {place.branch}
                                        </p>
                                        <ul className="mt-2 list-inside list-disc">
                                            {place.projects.map((project) => (
                                                <li key={project.id}>
                                                    {project.name} · PHP{' '}
                                                    {project.amount}
                                                </li>
                                            ))}
                                        </ul>
                                    </div>
                                ))}
                            </div>
                        ))}
                    </section>
                )}

                {/* Next Steps Card */}
                {transaction.requires_allocation ? (
                    <div className="rounded-xl border border-dashed border-border p-6 text-center">
                        <FileText className="mx-auto size-10 text-muted-foreground" />
                        <h3 className="mt-3 text-lg font-semibold">
                            Next: Allocate to Local Government Units
                        </h3>
                        <p className="mx-auto mt-1 max-w-md text-sm text-muted-foreground">
                            Choose locations, branches, and project amounts for
                            this transaction.
                        </p>
                        <div className="mt-5 flex justify-center gap-3">
                            <Button variant="default" asChild>
                                <Link href={createAllocation(transaction.id)}>
                                    Start LGU Allocation
                                </Link>
                            </Button>
                        </div>
                    </div>
                ) : (
                    <div className="rounded-xl border border-dashed border-border p-6 text-center">
                        <FileText className="mx-auto size-10 text-muted-foreground" />
                        <h3 className="mt-3 text-lg font-semibold">
                            Ready for document generation
                        </h3>
                        <p className="mx-auto mt-1 max-w-md text-sm text-muted-foreground">
                            No LGU or project allocation is required. Document
                            generation is not yet available.
                        </p>
                    </div>
                )}
            </div>
        </>
    );
}

ReceivingTransactionShow.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Transactions', href: '/receiving-transactions' },
    ],
};
