import { Head, Link, router } from '@inertiajs/react';
import { ClipboardCheck, Eye, Pencil, Trash2 } from 'lucide-react';

type Transaction = {
    id: number;
    batch: string;
    fund_number: string;
    saro: string | null;
    amount: string;
    transaction_date: string;
    release_type: { code: string };
};

type Props = {
    transactions: Transaction[];
};

export default function ProcessedTransactions({ transactions }: Props) {
    return (
        <>
            <Head title="Processed transactions" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Processed transactions
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Review fund transactions that have completed their
                        allocation.
                    </p>
                </div>

                <div className="rounded-xl border border-border bg-card p-6">
                    <div className="flex items-center gap-3">
                        <ClipboardCheck
                            className="size-5 text-primary"
                            aria-hidden="true"
                        />
                        <div>
                            <h2 className="font-semibold">
                                Completed allocations
                            </h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                {transactions.length} transaction
                                {transactions.length === 1 ? '' : 's'}{' '}
                                processed.
                            </p>
                        </div>
                    </div>

                    <div className="mt-6 overflow-x-auto">
                        {transactions.length === 0 ? (
                            <div className="py-12 text-center">
                                <h3 className="font-semibold">
                                    No processed transactions yet
                                </h3>
                                <p className="mt-2 text-sm text-muted-foreground">
                                    Completed allocations will appear here.
                                </p>
                            </div>
                        ) : (
                            <table className="w-full min-w-[60rem] text-left text-sm">
                                <thead className="border-b border-border text-muted-foreground">
                                    <tr>
                                        <th className="px-3 py-3 font-medium">
                                            Batch
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Fund type
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Fund number
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            SARO
                                        </th>
                                        <th className="px-3 py-3 text-right font-medium">
                                            Amount
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Transaction date
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Status
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {transactions.map((transaction) => (
                                        <tr key={transaction.id}>
                                            <td className="px-3 py-3">
                                                {transaction.batch}
                                            </td>
                                            <td className="px-3 py-3 font-medium">
                                                {transaction.release_type.code}
                                            </td>
                                            <td className="px-3 py-3">
                                                {transaction.fund_number}
                                            </td>
                                            <td className="px-3 py-3">
                                                {transaction.saro ?? '—'}
                                            </td>
                                            <td className="px-3 py-3 text-right">
                                                {transaction.amount}
                                            </td>
                                            <td className="px-3 py-3">
                                                {transaction.transaction_date.slice(
                                                    0,
                                                    10,
                                                )}
                                            </td>
                                            <td className="px-3 py-3">
                                                <span className="inline-flex rounded-full bg-primary/10 px-2.5 py-1 text-xs font-medium text-primary">
                                                    Processed
                                                </span>
                                            </td>
                                            <td className="px-3 py-3">
                                                <div className="flex items-center gap-1">
                                                    <Link
                                                        href={`/user/transactions/${transaction.id}`}
                                                        aria-label={`View transaction ${transaction.fund_number}`}
                                                        className="rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-foreground"
                                                    >
                                                        <Eye className="size-4" />
                                                    </Link>
                                                    <Link
                                                        href={`/user/transactions/${transaction.id}/edit`}
                                                        aria-label={`Edit transaction ${transaction.fund_number}`}
                                                        className="rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-foreground"
                                                    >
                                                        <Pencil className="size-4" />
                                                    </Link>
                                                    <button
                                                        type="button"
                                                        aria-label={`Delete transaction ${transaction.fund_number}`}
                                                        className="rounded-md p-2 text-destructive hover:bg-destructive/10"
                                                        onClick={() => {
                                                            if (
                                                                window.confirm(
                                                                    'Delete this processed transaction and its allocations?',
                                                                )
                                                            ) {
                                                                router.delete(
                                                                    `/user/transactions/${transaction.id}`,
                                                                );
                                                            }
                                                        }}
                                                    >
                                                        <Trash2 className="size-4" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        )}
                    </div>
                </div>
            </div>
        </>
    );
}

ProcessedTransactions.layout = {
    breadcrumbs: [
        {
            title: 'Processed transactions',
            href: '/user/processed-transactions',
        },
    ],
};
