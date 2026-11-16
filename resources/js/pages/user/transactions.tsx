import { Form, Head, Link } from '@inertiajs/react';
import { FileText, Plus } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { store } from '@/routes/user/transactions';

type ReleaseType = {
    id: number;
    code: string;
    name: string;
};

type FundTransaction = {
    id: number;
    batch: string;
    fund_number: string;
    saro: string | null;
    amount: string;
    transaction_date: string;
    description: string | null;
    status: 'pending';
    release_type: ReleaseType;
};

type Props = {
    releaseTypes: ReleaseType[];
    transactions: FundTransaction[];
};

export default function UserTransactions({
    releaseTypes,
    transactions,
}: Props) {
    return (
        <>
            <Head title="Fund transactions" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Fund transactions
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Create, review, and manage LGU fund transactions.
                    </p>
                </div>
                <div className="grid gap-6 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
                    <div className="rounded-xl border border-border bg-card p-6">
                        <div className="flex items-center gap-2">
                            <Plus
                                className="size-5 text-primary"
                                aria-hidden="true"
                            />
                            <h2 className="font-semibold">
                                New fund transaction
                            </h2>
                        </div>
                        <p className="mt-2 text-sm text-muted-foreground">
                            Complete the basic fund information to save a
                            transaction.
                        </p>
                        <Form
                            {...store.form()}
                            resetOnSuccess={[
                                'batch',
                                'fund_number',
                                'saro',
                                'amount',
                                'transaction_date',
                                'description',
                            ]}
                            className="mt-6 grid gap-4"
                        >
                            {({ errors, processing }) => (
                                <>
                                    <div className="grid gap-2">
                                        <Label htmlFor="release_type_id">
                                            Fund type
                                        </Label>
                                        <Select name="release_type_id" required>
                                            <SelectTrigger id="release_type_id">
                                                <SelectValue placeholder="Select fund type" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {releaseTypes.map((type) => (
                                                    <SelectItem
                                                        key={type.id}
                                                        value={String(type.id)}
                                                    >
                                                        {type.code}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                        <InputError
                                            message={errors.release_type_id}
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="batch">
                                            Transaction batch
                                        </Label>
                                        <Input
                                            id="batch"
                                            name="batch"
                                            placeholder="Example: BATCH-001"
                                            required
                                        />
                                        <InputError message={errors.batch} />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="fund_number">
                                            Fund number
                                        </Label>
                                        <Input
                                            id="fund_number"
                                            name="fund_number"
                                            required
                                        />
                                        <InputError
                                            message={errors.fund_number}
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="amount">Amount</Label>
                                        <Input
                                            id="amount"
                                            name="amount"
                                            type="number"
                                            min="0.01"
                                            step="0.01"
                                            required
                                        />
                                        <InputError message={errors.amount} />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="saro">SARO</Label>
                                        <Input
                                            id="saro"
                                            name="saro"
                                            placeholder="Enter SARO number"
                                            required
                                        />
                                        <InputError message={errors.saro} />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="transaction_date">
                                            Transaction date
                                        </Label>
                                        <Input
                                            id="transaction_date"
                                            name="transaction_date"
                                            type="date"
                                            required
                                        />
                                        <InputError
                                            message={errors.transaction_date}
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="description">
                                            Description
                                        </Label>
                                        <textarea
                                            id="description"
                                            name="description"
                                            className="min-h-24 rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                        />
                                        <InputError
                                            message={errors.description}
                                        />
                                    </div>
                                    <Button type="submit" disabled={processing}>
                                        {processing && (
                                            <span className="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" />
                                        )}
                                        Save transaction
                                    </Button>
                                </>
                            )}
                        </Form>
                    </div>

                    <div className="rounded-xl border border-border bg-card p-6">
                        <div className="flex items-center gap-2">
                            <FileText
                                className="size-5 text-primary"
                                aria-hidden="true"
                            />
                            <h2 className="font-semibold">
                                Saved transactions
                            </h2>
                        </div>
                        {transactions.length === 0 ? (
                            <p className="mt-6 text-sm text-muted-foreground">
                                No transactions have been saved yet.
                            </p>
                        ) : (
                            <div className="mt-4 overflow-x-auto">
                                <table className="w-full text-left text-sm">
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
                                                Action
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
                                                    {
                                                        transaction.release_type
                                                            .code
                                                    }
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
                                                    {transaction.release_type.code.startsWith(
                                                        'LGSF-',
                                                    ) ? (
                                                        <Link
                                                            href={`/user/transactions/${transaction.id}/allocation`}
                                                            className="font-medium text-primary hover:underline"
                                                        >
                                                            Process allocation
                                                        </Link>
                                                    ) : (
                                                        <span className="text-muted-foreground">
                                                            Not available
                                                        </span>
                                                    )}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </>
    );
}

UserTransactions.layout = {
    breadcrumbs: [{ title: 'Fund transactions', href: '/user/transactions' }],
};
