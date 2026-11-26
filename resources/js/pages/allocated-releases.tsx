import { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { ArrowRight, FileSpreadsheet, Search } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { dashboard } from '@/routes';
import { index as allocatedReleasesIndex } from '@/routes/allocated-releases';
import {
    index as transactionsIndex,
    show as transactionShow,
} from '@/routes/receiving-transactions';

type AllocatedTransaction = {
    id: number;
    batch_number: string | null;
    fund_number: string;
    release_name: string;
    release_type: string | null;
    bank_name: string;
    saro_number: string | null;
    nca_number: string | null;
    transaction_date: string | null;
    total_amount: string;
    allocated_amount: string;
    allocation_count: number;
};

type Props = {
    transactions: AllocatedTransaction[];
};

const currency = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

export default function AllocatedReleases({ transactions }: Props) {
    const [search, setSearch] = useState('');
    const query = search.trim().toLowerCase();
    const filtered = transactions.filter((transaction) =>
        [
            String(transaction.id),
            transaction.batch_number,
            transaction.fund_number,
            transaction.release_name,
            transaction.release_type,
            transaction.bank_name,
            transaction.saro_number,
            transaction.nca_number,
        ].some((value) => value?.toLowerCase().includes(query)),
    );

    return (
        <>
            <Head title="Allocated Releases" />
            <div className="flex flex-col gap-6 p-4 md:p-8">
                <header>
                    <p className="text-sm font-medium text-muted-foreground">
                        Fund workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Allocated releases
                    </h1>
                    <p className="mt-2 max-w-2xl text-muted-foreground">
                        Review transactions with saved fund allocations,
                        including those that are not yet fully allocated.
                    </p>
                </header>

                <div className="flex items-start gap-3 rounded-xl border bg-muted/30 p-4 sm:p-5">
                    <FileSpreadsheet
                        className="mt-0.5 size-5 shrink-0 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <div className="min-w-0">
                        <div className="flex flex-wrap items-center gap-2">
                            <h2 className="font-semibold">Excel sheets</h2>
                            <Badge variant="secondary">Coming soon</Badge>
                        </div>
                        <p className="mt-1 text-sm text-muted-foreground">
                            Excel generation is not available yet. You can
                            review saved allocations here in the meantime.
                        </p>
                    </div>
                </div>

                <section
                    aria-labelledby="allocated-heading"
                    className="space-y-4"
                >
                    <div className="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h2
                                id="allocated-heading"
                                className="text-lg font-semibold"
                            >
                                Saved allocations
                            </h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                {transactions.length}{' '}
                                {transactions.length === 1
                                    ? 'transaction'
                                    : 'transactions'}{' '}
                                with saved allocations
                            </p>
                        </div>
                        {transactions.length > 0 && (
                            <div className="w-full sm:max-w-sm">
                                <Label
                                    htmlFor="allocated-search"
                                    className="sr-only"
                                >
                                    Search allocated releases
                                </Label>
                                <div className="relative">
                                    <Search
                                        className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                                        aria-hidden="true"
                                    />
                                    <Input
                                        id="allocated-search"
                                        type="search"
                                        placeholder="Search batch, fund, reference or bank"
                                        value={search}
                                        onChange={(event) =>
                                            setSearch(event.target.value)
                                        }
                                        className="bg-background pl-9"
                                    />
                                </div>
                            </div>
                        )}
                    </div>

                    {transactions.length === 0 ? (
                        <div className="rounded-xl border border-dashed bg-card p-6">
                            <h3 className="font-semibold">
                                No saved allocations yet
                            </h3>
                            <p className="mt-2 text-sm text-muted-foreground">
                                Once you save an allocation for a transaction,
                                it will appear here.
                            </p>
                            <Button asChild variant="outline" className="mt-4">
                                <Link href={transactionsIndex()}>
                                    View transactions
                                    <ArrowRight aria-hidden="true" />
                                </Link>
                            </Button>
                        </div>
                    ) : filtered.length === 0 ? (
                        <p className="rounded-xl border border-dashed p-6 text-sm text-muted-foreground">
                            No allocated releases match your search. Try another
                            search term.
                        </p>
                    ) : (
                        <>
                            <p
                                className="text-sm text-muted-foreground"
                                aria-live="polite"
                            >
                                Showing {filtered.length} of{' '}
                                {transactions.length}
                            </p>
                            <div className="space-y-3">
                                {filtered.map((transaction) => (
                                    <article
                                        key={transaction.id}
                                        className="rounded-xl border bg-card p-5 sm:p-6"
                                    >
                                        <div className="flex flex-wrap items-start justify-between gap-4">
                                            <div className="min-w-0">
                                                <div className="flex flex-wrap items-center gap-2">
                                                    <h3 className="font-semibold break-words">
                                                        {transaction.batch_number
                                                            ? `Batch ${transaction.batch_number}`
                                                            : `Transaction #${transaction.id}`}
                                                    </h3>
                                                    <Badge variant="secondary">
                                                        {
                                                            transaction.release_name
                                                        }
                                                        {transaction.release_type
                                                            ? ` / ${transaction.release_type}`
                                                            : ''}
                                                    </Badge>
                                                </div>
                                                <p className="mt-1 text-sm text-muted-foreground">
                                                    {
                                                        transaction.allocation_count
                                                    }{' '}
                                                    saved{' '}
                                                    {transaction.allocation_count ===
                                                    1
                                                        ? 'allocation'
                                                        : 'allocations'}
                                                </p>
                                            </div>
                                            <Button
                                                asChild
                                                variant="outline"
                                                size="sm"
                                            >
                                                <Link
                                                    href={transactionShow(
                                                        transaction.id,
                                                    )}
                                                >
                                                    View details
                                                    <span className="sr-only">
                                                        {' '}
                                                        for{' '}
                                                        {transaction.batch_number
                                                            ? `batch ${transaction.batch_number}`
                                                            : `transaction ${transaction.id}`}
                                                    </span>
                                                    <ArrowRight aria-hidden="true" />
                                                </Link>
                                            </Button>
                                        </div>

                                        <dl className="mt-5 grid gap-x-6 gap-y-4 border-t pt-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    Allocated amount
                                                </dt>
                                                <dd className="mt-1 font-semibold tabular-nums">
                                                    {currency.format(
                                                        Number(
                                                            transaction.allocated_amount,
                                                        ),
                                                    )}
                                                </dd>
                                            </div>
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    Transaction amount
                                                </dt>
                                                <dd className="mt-1 font-medium tabular-nums">
                                                    {currency.format(
                                                        Number(
                                                            transaction.total_amount,
                                                        ),
                                                    )}
                                                </dd>
                                            </div>
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    Fund number
                                                </dt>
                                                <dd className="mt-1 font-medium break-words">
                                                    {transaction.fund_number}
                                                </dd>
                                            </div>
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    Release bank
                                                </dt>
                                                <dd className="mt-1 font-medium break-words">
                                                    {transaction.bank_name}
                                                </dd>
                                            </div>
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    SARO number
                                                </dt>
                                                <dd className="mt-1 break-words">
                                                    {transaction.saro_number ??
                                                        'Not recorded'}
                                                </dd>
                                            </div>
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    NCA number
                                                </dt>
                                                <dd className="mt-1 break-words">
                                                    {transaction.nca_number ??
                                                        'Not recorded'}
                                                </dd>
                                            </div>
                                            <div className="min-w-0">
                                                <dt className="text-muted-foreground">
                                                    Transaction date
                                                </dt>
                                                <dd className="mt-1">
                                                    {transaction.transaction_date ??
                                                        'Not recorded'}
                                                </dd>
                                            </div>
                                        </dl>
                                    </article>
                                ))}
                            </div>
                        </>
                    )}
                </section>
            </div>
        </>
    );
}

AllocatedReleases.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Allocated releases', href: allocatedReleasesIndex() },
    ],
};
