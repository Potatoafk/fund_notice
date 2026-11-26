import { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { Eye, MoreHorizontal, Plus, Search, Trash2 } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    matchesTransactionFilters,
    type TransactionFilterFields,
} from '@/lib/transaction-filters';
import { dashboard } from '@/routes';

type Transaction = TransactionFilterFields & {
    id: number;
    total_amount: number;
    transaction_date: string | null;
    created_at: string | null;
};

type Props = {
    transactions: Transaction[];
};

export default function ReceivingTransactionsIndex({ transactions }: Props) {
    const { errors } = usePage().props;
    const [search, setSearch] = useState('');
    const [release, setRelease] = useState('');
    const [status, setStatus] = useState('');
    const [bank, setBank] = useState('');
    const [deleteTarget, setDeleteTarget] = useState<Transaction | null>(null);
    const [deleting, setDeleting] = useState(false);

    const filtered = transactions.filter((transaction) =>
        matchesTransactionFilters(transaction, {
            search,
            release,
            status,
            bank,
        }),
    );
    const releases = [
        ...new Set(transactions.map((t) => t.release_name)),
    ].sort();
    const statuses = [...new Set(transactions.map((t) => t.status))].sort();
    const banks = [...new Set(transactions.map((t) => t.bank_name))].sort();
    const hasFilters = !!(search.trim() || release || status || bank);

    const clearFilters = () => {
        setSearch('');
        setRelease('');
        setStatus('');
        setBank('');
    };

    const selectClass =
        'border-input focus-visible:border-ring focus-visible:ring-ring/50 flex h-9 w-full rounded-md border bg-background px-3 py-1 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm';

    const confirmDelete = (t: Transaction) => setDeleteTarget(t);

    const handleDelete = () => {
        if (!deleteTarget) return;
        setDeleting(true);
        router.delete(`/receiving-transactions/${deleteTarget.id}`, {
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    const formatCurrency = (amount: number) =>
        new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
        }).format(amount);

    return (
        <>
            <Head title="Fund Transactions" />

            <div className="flex flex-col gap-6 p-4 md:p-8">
                <InputError message={errors.transaction} />
                {/* Header */}
                <div className="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 className="text-3xl font-semibold tracking-tight">
                            Fund Transactions
                        </h1>
                        <p className="mt-1 text-sm text-muted-foreground">
                            All recorded NADAI fund transactions.{' '}
                            <span className="font-medium text-foreground">
                                {transactions.length} total
                            </span>
                        </p>
                    </div>

                    <Link href="/releases/lgsf/types">
                        <Button>
                            <Plus className="size-4" />
                            New Transaction
                        </Button>
                    </Link>
                </div>

                <section
                    aria-label="Filter transactions"
                    className="rounded-xl border bg-card p-4"
                >
                    <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="transaction-search">Search</Label>
                            <div className="relative">
                                <Search
                                    className="pointer-events-none absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-muted-foreground"
                                    aria-hidden="true"
                                />
                                <Input
                                    id="transaction-search"
                                    type="search"
                                    placeholder="Batch, fund, SARO, NCA…"
                                    className="bg-background pl-9"
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                />
                            </div>
                        </div>
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="transaction-release">Release</Label>
                            <select
                                id="transaction-release"
                                className={selectClass}
                                value={release}
                                onChange={(e) => setRelease(e.target.value)}
                            >
                                <option value="">All releases</option>
                                {releases.map((name) => (
                                    <option key={name} value={name}>
                                        {name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="transaction-status">Status</Label>
                            <select
                                id="transaction-status"
                                className={selectClass}
                                value={status}
                                onChange={(e) => setStatus(e.target.value)}
                            >
                                <option value="">All statuses</option>
                                {statuses.map((name) => (
                                    <option key={name} value={name}>
                                        {name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="min-w-0 space-y-2">
                            <Label htmlFor="transaction-bank">Bank</Label>
                            <select
                                id="transaction-bank"
                                className={selectClass}
                                value={bank}
                                onChange={(e) => setBank(e.target.value)}
                            >
                                <option value="">All banks</option>
                                {banks.map((name) => (
                                    <option key={name} value={name}>
                                        {name}
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>
                    <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <p
                            className="text-sm text-muted-foreground"
                            aria-live="polite"
                        >
                            Showing {filtered.length} of {transactions.length}{' '}
                            transaction{transactions.length !== 1 ? 's' : ''}.
                        </p>
                        {hasFilters && (
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                onClick={clearFilters}
                            >
                                Clear filters
                            </Button>
                        )}
                    </div>
                </section>

                {/* Table */}
                <div className="overflow-hidden rounded-xl border border-border bg-card shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b border-border bg-muted/40">
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        Batch No.
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        Fund No.
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        Release / Type
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        SARO No.
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        NCA No.
                                    </th>
                                    <th className="px-4 py-3 text-right font-medium whitespace-nowrap text-muted-foreground">
                                        Amount
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        Bank
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        Date
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium whitespace-nowrap text-muted-foreground">
                                        Status
                                    </th>
                                    <th className="px-4 py-3 text-right font-medium whitespace-nowrap text-muted-foreground">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {filtered.length === 0 ? (
                                    <tr>
                                        <td
                                            colSpan={10}
                                            className="px-4 py-16 text-center text-muted-foreground"
                                        >
                                            {transactions.length === 0
                                                ? 'No transactions recorded yet. Create the first one.'
                                                : 'No transactions match your search and filters.'}
                                        </td>
                                    </tr>
                                ) : (
                                    filtered.map((t) => (
                                        <tr
                                            key={t.id}
                                            className="border-b border-border transition-colors last:border-0 hover:bg-muted/30"
                                        >
                                            <td className="px-4 py-3 font-medium whitespace-nowrap">
                                                {t.batch_number ?? (
                                                    <span className="text-muted-foreground">
                                                        —
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                {t.fund_number}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                <span className="font-medium">
                                                    {t.release_name}
                                                </span>
                                                {t.release_type && (
                                                    <span className="ml-1 text-muted-foreground">
                                                        ({t.release_type})
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 font-mono text-xs whitespace-nowrap">
                                                {t.saro_number ?? (
                                                    <span className="font-sans text-muted-foreground">
                                                        —
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 font-mono text-xs whitespace-nowrap">
                                                {t.nca_number ?? (
                                                    <span className="font-sans text-muted-foreground">
                                                        —
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-right whitespace-nowrap tabular-nums">
                                                {formatCurrency(t.total_amount)}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                {t.bank_name}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                                {t.transaction_date ?? '—'}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                <Badge
                                                    variant={
                                                        t.status ===
                                                            'Processed' ||
                                                        t.status === 'Allocated'
                                                            ? 'default'
                                                            : 'secondary'
                                                    }
                                                >
                                                    {t.status}
                                                </Badge>
                                            </td>
                                            <td className="px-4 py-3 text-right whitespace-nowrap">
                                                <DropdownMenu>
                                                    <DropdownMenuTrigger
                                                        asChild
                                                    >
                                                        <Button
                                                            variant="ghost"
                                                            size="icon"
                                                            className="size-8"
                                                            aria-label={`Actions for ${t.batch_number ?? `transaction #${t.id}`}`}
                                                        >
                                                            <MoreHorizontal className="size-4" />
                                                        </Button>
                                                    </DropdownMenuTrigger>
                                                    <DropdownMenuContent align="end">
                                                        <DropdownMenuItem
                                                            asChild
                                                        >
                                                            <Link
                                                                href={`/receiving-transactions/${t.id}`}
                                                                className="flex items-center gap-2"
                                                            >
                                                                <Eye className="size-4" />
                                                                View details
                                                            </Link>
                                                        </DropdownMenuItem>
                                                        <DropdownMenuSeparator />
                                                        <DropdownMenuItem
                                                            onClick={() =>
                                                                confirmDelete(t)
                                                            }
                                                            className="text-destructive focus:text-destructive"
                                                        >
                                                            <Trash2 className="size-4" />
                                                            Delete
                                                        </DropdownMenuItem>
                                                    </DropdownMenuContent>
                                                </DropdownMenu>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {/* Delete confirmation dialog */}
            <Dialog
                open={deleteTarget !== null}
                onOpenChange={(open) => !open && setDeleteTarget(null)}
            >
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Delete Transaction</DialogTitle>
                        <DialogDescription>
                            Are you sure you want to delete{' '}
                            <span className="font-semibold">
                                {deleteTarget?.batch_number
                                    ? `Batch ${deleteTarget.batch_number}`
                                    : `Transaction #${deleteTarget?.id}`}
                            </span>
                            ? This action cannot be undone.
                        </DialogDescription>
                    </DialogHeader>
                    <DialogFooter>
                        <Button
                            variant="outline"
                            onClick={() => setDeleteTarget(null)}
                            disabled={deleting}
                        >
                            Cancel
                        </Button>
                        <Button
                            variant="destructive"
                            onClick={handleDelete}
                            disabled={deleting}
                        >
                            {deleting ? 'Deleting…' : 'Delete'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}

ReceivingTransactionsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Fund Transactions', href: '/receiving-transactions' },
    ],
};
