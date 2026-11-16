import { Form, Head, Link } from '@inertiajs/react';
import { ArrowLeft, Pencil } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type ReleaseType = { id: number; code: string; name: string };
type Transaction = {
    id: number;
    release_type_id: number;
    batch: string;
    fund_number: string;
    saro: string;
    amount: string;
    transaction_date: string;
    description: string | null;
    status: 'pending' | 'allocated';
};

type Props = {
    transaction: Transaction;
    releaseTypes: ReleaseType[];
};

export default function EditTransaction({
    transaction,
    releaseTypes,
}: Props) {
    return (
        <>
            <Head title="Edit transaction" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <Link
                        href="/user/processed-transactions"
                        className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                    >
                        <ArrowLeft className="size-4" />
                        Back to processed transactions
                    </Link>
                    <h1 className="mt-4 text-3xl font-semibold tracking-tight">
                        Edit fund transaction
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Update the transaction information on this page.
                    </p>
                </div>

                <div className="max-w-2xl rounded-xl border border-border bg-card p-6">
                    <div className="flex items-center gap-2">
                        <Pencil className="size-5 text-primary" />
                        <h2 className="font-semibold">Transaction details</h2>
                    </div>
                    <Form
                        action={`/user/transactions/${transaction.id}`}
                        method="put"
                        className="mt-6 grid gap-4"
                    >
                        {({ errors, processing }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="release_type_id">
                                        Fund type
                                    </Label>
                                    <select
                                        id="release_type_id"
                                        name="release_type_id"
                                        defaultValue={String(
                                            transaction.release_type_id,
                                        )}
                                        required
                                        className="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
                                    >
                                        {releaseTypes.map((type) => (
                                            <option
                                                key={type.id}
                                                value={type.id}
                                            >
                                                {type.code}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError
                                        message={errors.release_type_id}
                                    />
                                </div>
                                {[
                                    ['batch', 'Transaction batch', 'text'],
                                    ['fund_number', 'Fund number', 'text'],
                                    ['saro', 'SARO', 'text'],
                                ].map(([name, label, type]) => (
                                    <div key={name} className="grid gap-2">
                                        <Label htmlFor={name}>{label}</Label>
                                        <Input
                                            id={name}
                                            name={name}
                                            type={type}
                                            defaultValue={
                                                transaction[
                                                    name as keyof Transaction
                                                ] as string
                                            }
                                            required
                                        />
                                        <InputError
                                            message={errors[name as keyof typeof errors]}
                                        />
                                    </div>
                                ))}
                                <div className="grid gap-2">
                                    <Label htmlFor="amount">Amount</Label>
                                    <Input
                                        id="amount"
                                        name="amount"
                                        type="number"
                                        min="0.01"
                                        step="0.01"
                                        defaultValue={transaction.amount}
                                        required
                                    />
                                    <InputError message={errors.amount} />
                                    {transaction.status === 'allocated' && (
                                        <p className="text-xs text-muted-foreground">
                                            Allocated transaction amounts cannot
                                            be changed.
                                        </p>
                                    )}
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="transaction_date">
                                        Transaction date
                                    </Label>
                                    <Input
                                        id="transaction_date"
                                        name="transaction_date"
                                        type="date"
                                        defaultValue={transaction.transaction_date.slice(
                                            0,
                                            10,
                                        )}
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
                                        defaultValue={
                                            transaction.description ?? ''
                                        }
                                        className="min-h-24 rounded-md border border-input bg-transparent px-3 py-2 text-sm"
                                    />
                                    <InputError
                                        message={errors.description}
                                    />
                                </div>
                                <Button type="submit" disabled={processing}>
                                    {processing && (
                                        <span className="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" />
                                    )}
                                    Save changes
                                </Button>
                            </>
                        )}
                    </Form>
                </div>
            </div>
        </>
    );
}

EditTransaction.layout = {
    breadcrumbs: [
        { title: 'Processed transactions', href: '/user/processed-transactions' },
        { title: 'Edit transaction', href: '#' },
    ],
};
