import { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    Eye,
    MoreHorizontal,
    Plus,
    Search,
    Trash2,
} from 'lucide-react';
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
import { dashboard } from '@/routes';

type Transaction = {
    id: number;
    batch_number: string | null;
    fund_number: string;
    release_name: string;
    release_type: string | null;
    saro_number: string | null;
    nca_number: string | null;
    total_amount: number;
    bank_name: string;
    transaction_date: string | null;
    status: string;
    created_at: string | null;
};

type Props = {
    transactions: Transaction[];
};

export default function ReceivingTransactionsIndex({ transactions }: Props) {
    const { errors } = usePage().props;
    const [search, setSearch] = useState('');
    const [deleteTarget, setDeleteTarget] = useState<Transaction | null>(null);
    const [deleting, setDeleting] = useState(false);

    const filtered = transactions.filter((t) => {
        const q = search.toLowerCase();
        return (
            t.batch_number?.toLowerCase().includes(q) ||
            t.fund_number.toLowerCase().includes(q) ||
            t.release_name.toLowerCase().includes(q) ||
            (t.release_type ?? '').toLowerCase().includes(q) ||
            (t.saro_number ?? '').toLowerCase().includes(q) ||
            (t.nca_number ?? '').toLowerCase().includes(q) ||
            t.bank_name.toLowerCase().includes(q) ||
            t.status.toLowerCase().includes(q)
        );
    });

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

                {/* Search */}
                <div className="relative max-w-sm">
                    <Search className="absolute left-2.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                    <Input
                        type="search"
                        placeholder="Search by batch, fund, SARO, NCA, bank…"
                        className="pl-9"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                    />
                </div>

                {/* Table */}
                <div className="overflow-hidden rounded-xl border border-border bg-card shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b border-border bg-muted/40">
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        Batch No.
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        Fund No.
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        Release / Type
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        SARO No.
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        NCA No.
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-right font-medium text-muted-foreground">
                                        Amount
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        Bank
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        Date
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-left font-medium text-muted-foreground">
                                        Status
                                    </th>
                                    <th className="whitespace-nowrap px-4 py-3 text-right font-medium text-muted-foreground">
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
                                            {search
                                                ? 'No transactions match your search.'
                                                : 'No transactions recorded yet. Create the first one.'}
                                        </td>
                                    </tr>
                                ) : (
                                    filtered.map((t) => (
                                        <tr
                                            key={t.id}
                                            className="border-b border-border last:border-0 transition-colors hover:bg-muted/30"
                                        >
                                            <td className="whitespace-nowrap px-4 py-3 font-medium">
                                                {t.batch_number ?? (
                                                    <span className="text-muted-foreground">—</span>
                                                )}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3">
                                                {t.fund_number}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3">
                                                <span className="font-medium">
                                                    {t.release_name}
                                                </span>
                                                {t.release_type && (
                                                    <span className="ml-1 text-muted-foreground">
                                                        ({t.release_type})
                                                    </span>
                                                )}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3 font-mono text-xs">
                                                {t.saro_number ?? (
                                                    <span className="font-sans text-muted-foreground">—</span>
                                                )}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3 font-mono text-xs">
                                                {t.nca_number ?? (
                                                    <span className="font-sans text-muted-foreground">—</span>
                                                )}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                                {formatCurrency(t.total_amount)}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3">
                                                {t.bank_name}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3 text-muted-foreground">
                                                {t.transaction_date ?? '—'}
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3">
                                                <Badge
                                                    variant={
                                                        t.status === 'Processed'
                                                            ? 'default'
                                                            : 'secondary'
                                                    }
                                                >
                                                    {t.status}
                                                </Badge>
                                            </td>
                                            <td className="whitespace-nowrap px-4 py-3 text-right">
                                                <DropdownMenu>
                                                    <DropdownMenuTrigger asChild>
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
                                                        <DropdownMenuItem asChild>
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
                                                            onClick={() => confirmDelete(t)}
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

                {/* Summary row */}
                {filtered.length > 0 && (
                    <p className="text-xs text-muted-foreground">
                        Showing {filtered.length} of {transactions.length} transaction
                        {transactions.length !== 1 ? 's' : ''}.
                        {search && ' Clear search to see all.'}
                    </p>
                )}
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
