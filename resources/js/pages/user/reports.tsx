import { Head, router } from '@inertiajs/react';

type Transaction = {
    id: number;
    batch: string;
    fund_number: string;
    amount: string;
    transaction_date: string;
    status: 'pending' | 'allocated';
    release_type: { code: string };
};

type Props = {
    status: '' | 'pending' | 'allocated';
    transactions: Transaction[];
};

export default function UserReports({ status, transactions }: Props) {
    const statusLabel = (value: Transaction['status']) =>
        value === 'allocated' ? 'Allocated' : 'Pending';

    return (
        <>
            <Head title="Reports" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Reports
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Review transactions in a separate table and filter them
                        by status.
                    </p>
                </div>
                <div className="rounded-xl border border-border bg-card p-6">
                    <div className="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h2 className="font-semibold">Transactions</h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                {transactions.length} transaction
                                {transactions.length === 1 ? '' : 's'} found.
                            </p>
                        </div>
                        <label className="grid gap-2 text-sm font-medium">
                            Status
                            <select
                                value={status}
                                onChange={(event) =>
                                    router.get(
                                        '/user/reports',
                                        event.target.value
                                            ? { status: event.target.value }
                                            : {},
                                        { preserveState: true, replace: true },
                                    )
                                }
                                className="h-9 min-w-44 rounded-md border border-input bg-transparent px-3 text-sm font-normal outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                            >
                                <option value="">All statuses</option>
                                <option value="pending">Pending</option>
                                <option value="allocated">Allocated</option>
                            </select>
                        </label>
                    </div>
                    <div className="mt-6 overflow-x-auto">
                        {transactions.length === 0 ? (
                            <p className="py-8 text-center text-sm text-muted-foreground">
                                No transactions match this status.
                            </p>
                        ) : (
                            <table className="w-full min-w-[50rem] text-left text-sm">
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
                                        <th className="px-3 py-3 text-right font-medium">
                                            Amount
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Date
                                        </th>
                                        <th className="px-3 py-3 font-medium">
                                            Status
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
                                                {statusLabel(
                                                    transaction.status,
                                                )}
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

UserReports.layout = {
    breadcrumbs: [{ title: 'Reports', href: '/user/reports' }],
};
