import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Pencil } from 'lucide-react';

type Project = { name: string; amount: string };
type Allocation = {
    id: number;
    allocation_level: string;
    amount: string;
    bank: { name: string } | null;
    nca: { nca_number: string } | null;
    province: { name: string } | null;
    municipality: { name: string } | null;
    barangay: { name: string } | null;
    projects: Project[];
};
type Props = {
    transaction: {
        id: number;
        batch: string;
        fund_number: string;
        saro: string;
        amount: string;
        transaction_date: string;
        description: string | null;
        status: string;
        release_type: { code: string; name: string };
        allocations: Allocation[];
    };
};

export default function ShowTransaction({ transaction }: Props) {
    return (
        <>
            <Head title="Transaction details" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <Link
                            href="/user/processed-transactions"
                            className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                        >
                            <ArrowLeft className="size-4" />
                            Back to processed transactions
                        </Link>
                        <h1 className="mt-4 text-3xl font-semibold tracking-tight">
                            Transaction details
                        </h1>
                    </div>
                    <Link
                        href={`/user/transactions/${transaction.id}/edit`}
                        className="inline-flex h-9 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        <Pencil className="size-4" />
                        Edit transaction
                    </Link>
                </div>

                <section className="rounded-xl border border-border bg-card p-6">
                    <h2 className="font-semibold">Fund information</h2>
                    <dl className="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {[
                            ['Batch', transaction.batch],
                            ['Fund type', transaction.release_type.code],
                            ['Fund number', transaction.fund_number],
                            ['SARO', transaction.saro],
                            ['Amount', transaction.amount],
                            [
                                'Transaction date',
                                transaction.transaction_date.slice(0, 10),
                            ],
                            ['Status', transaction.status],
                        ].map(([label, value]) => (
                            <div key={label}>
                                <dt className="text-sm text-muted-foreground">
                                    {label}
                                </dt>
                                <dd className="mt-1 font-medium">{value}</dd>
                            </div>
                        ))}
                    </dl>
                    {transaction.description && (
                        <div className="mt-5 border-t border-border pt-5">
                            <dt className="text-sm text-muted-foreground">
                                Description
                            </dt>
                            <dd className="mt-1">{transaction.description}</dd>
                        </div>
                    )}
                </section>

                <section className="rounded-xl border border-border bg-card p-6">
                    <h2 className="font-semibold">Allocations</h2>
                    {transaction.allocations.length === 0 ? (
                        <p className="mt-4 text-sm text-muted-foreground">
                            No allocations have been recorded.
                        </p>
                    ) : (
                        <div className="mt-4 overflow-x-auto">
                            <table className="w-full min-w-[50rem] text-left text-sm">
                                <thead className="border-b border-border text-muted-foreground">
                                    <tr>
                                        <th className="px-3 py-3 font-medium">Level</th>
                                        <th className="px-3 py-3 font-medium">Place</th>
                                        <th className="px-3 py-3 font-medium">Bank</th>
                                        <th className="px-3 py-3 font-medium">NCA</th>
                                        <th className="px-3 py-3 text-right font-medium">Amount</th>
                                        <th className="px-3 py-3 font-medium">Projects</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {transaction.allocations.map((allocation) => (
                                        <tr key={allocation.id}>
                                            <td className="px-3 py-3 capitalize">{allocation.allocation_level}</td>
                                            <td className="px-3 py-3">
                                                {allocation.province?.name ??
                                                    allocation.municipality?.name ??
                                                    allocation.barangay?.name ??
                                                    '—'}
                                            </td>
                                            <td className="px-3 py-3">{allocation.bank?.name ?? '—'}</td>
                                            <td className="px-3 py-3">{allocation.nca?.nca_number ?? '—'}</td>
                                            <td className="px-3 py-3 text-right">{allocation.amount}</td>
                                            <td className="px-3 py-3">
                                                {allocation.projects.map((project) => project.name).join(', ')}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

ShowTransaction.layout = {
    breadcrumbs: [
        { title: 'Processed transactions', href: '/user/processed-transactions' },
        { title: 'Transaction details', href: '#' },
    ],
};
