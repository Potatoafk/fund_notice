import { FormEventHandler } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft, ArrowRight, FileText } from 'lucide-react';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/receiving-transactions';

type BankOption = {
    id: number;
    bank_name: string;
};

export type ReceivingTransactionFormProps = {
    releaseName: string;
    type: string | null;
    release: {
        id: number;
        name: string;
    };
    releaseType: {
        id: number;
        name: string;
    } | null;
    fundNumbers: string[];
    banks: BankOption[];
    defaultDate: string;
    backHref: string;
    backLabel: string;
};

export default function ReceivingTransactionForm({
    releaseName,
    type,
    release,
    releaseType,
    fundNumbers,
    banks,
    defaultDate,
    backHref,
    backLabel,
}: ReceivingTransactionFormProps) {
    const { data, setData, post, processing, errors, hasErrors } = useForm({
        batch_number: '',
        total_amount: '',
        fund_number: '',
        bank_id: banks.length > 0 ? String(banks[0].id) : '',
        transaction_date: defaultDate,
        saro_number: '',
        saro_date: '',
        nca_number: '',
        nca_date: '',
        release_id: String(release.id),
        release_type_id: releaseType ? String(releaseType.id) : '',
    });

    const submit: FormEventHandler = (event) => {
        event.preventDefault();
        post(store.url());
    };

    return (
        <>
            <Head title={`${type ?? releaseName} - New Fund Notice`} />

            <div className="flex flex-col gap-8 p-4 md:p-8">
                <header>
                    <Link
                        href={backHref}
                        className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-ring"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        {backLabel}
                    </Link>
                    <div className="mt-6 flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p className="text-sm font-medium text-primary">
                                {releaseName} release
                            </p>
                            <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                                New fund notice
                            </h1>
                            <p className="mt-2 max-w-2xl text-muted-foreground">
                                Enter the details from the notice to record this
                                transaction.
                            </p>
                        </div>
                        <Badge variant="secondary">
                            {releaseName}
                            {type ? ` / ${type}` : ''}
                        </Badge>
                    </div>
                </header>

                <div className="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
                    <form
                        onSubmit={submit}
                        className="min-w-0 rounded-xl border bg-card"
                    >
                        <input
                            type="hidden"
                            name="release_id"
                            value={data.release_id}
                        />
                        <input
                            type="hidden"
                            name="release_type_id"
                            value={data.release_type_id}
                        />

                        <div className="space-y-6 p-5 sm:p-6">
                            <div>
                                <h2 className="text-lg font-semibold">
                                    Transaction details
                                </h2>
                                <p className="mt-1 text-sm text-muted-foreground">
                                    All fields are required unless marked
                                    optional.
                                </p>
                            </div>

                            {hasErrors && (
                                <div
                                    role="alert"
                                    className="rounded-lg border border-destructive/40 bg-destructive/10 p-4 text-sm text-foreground"
                                >
                                    <p className="font-medium">
                                        Please check the details below.
                                    </p>
                                    {errors.release_id && (
                                        <p className="mt-1">
                                            {errors.release_id}
                                        </p>
                                    )}
                                    {errors.release_type_id && (
                                        <p className="mt-1">
                                            {errors.release_type_id}
                                        </p>
                                    )}
                                </div>
                            )}

                            <div className="grid gap-5 sm:grid-cols-2">
                                <div className="space-y-2">
                                    <Label htmlFor="batch_number">
                                        Batch number{' '}
                                        <span className="text-muted-foreground">
                                            (optional)
                                        </span>
                                    </Label>
                                    <Input
                                        id="batch_number"
                                        type="text"
                                        placeholder="Enter batch number"
                                        value={data.batch_number}
                                        onChange={(event) =>
                                            setData(
                                                'batch_number',
                                                event.target.value,
                                            )
                                        }
                                        aria-invalid={!!errors.batch_number}
                                        aria-describedby={
                                            errors.batch_number
                                                ? 'batch-number-error'
                                                : undefined
                                        }
                                        autoFocus
                                    />
                                    <InputError
                                        id="batch-number-error"
                                        message={errors.batch_number}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="transaction_date">
                                        Transaction date
                                    </Label>
                                    <Input
                                        id="transaction_date"
                                        type="date"
                                        value={data.transaction_date}
                                        onChange={(event) =>
                                            setData(
                                                'transaction_date',
                                                event.target.value,
                                            )
                                        }
                                        aria-invalid={!!errors.transaction_date}
                                        aria-describedby={
                                            errors.transaction_date
                                                ? 'transaction-date-help transaction-date-error'
                                                : 'transaction-date-help'
                                        }
                                        required
                                    />
                                    <p
                                        id="transaction-date-help"
                                        className="text-xs text-muted-foreground"
                                    >
                                        Defaults to today; change it if needed.
                                    </p>
                                    <InputError
                                        id="transaction-date-error"
                                        message={errors.transaction_date}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="fund_number">
                                        Fund number
                                    </Label>
                                    <Input
                                        id="fund_number"
                                        list="fund-number-options"
                                        type="text"
                                        placeholder="Enter or select a fund number"
                                        value={data.fund_number}
                                        onChange={(event) =>
                                            setData(
                                                'fund_number',
                                                event.target.value,
                                            )
                                        }
                                        aria-invalid={!!errors.fund_number}
                                        aria-describedby={
                                            errors.fund_number
                                                ? 'fund-number-help fund-number-error'
                                                : 'fund-number-help'
                                        }
                                        required
                                    />
                                    <datalist id="fund-number-options">
                                        {fundNumbers.map((fundNumber) => (
                                            <option
                                                key={fundNumber}
                                                value={fundNumber}
                                            />
                                        ))}
                                    </datalist>
                                    <p
                                        id="fund-number-help"
                                        className="text-xs text-muted-foreground"
                                    >
                                        Choose an existing number or enter a new
                                        one.
                                    </p>
                                    <InputError
                                        id="fund-number-error"
                                        message={errors.fund_number}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="total_amount">
                                        Total amount (PHP)
                                    </Label>
                                    <Input
                                        id="total_amount"
                                        type="number"
                                        step="0.01"
                                        min="0.01"
                                        placeholder="0.00"
                                        value={data.total_amount}
                                        onChange={(event) =>
                                            setData(
                                                'total_amount',
                                                event.target.value,
                                            )
                                        }
                                        aria-invalid={!!errors.total_amount}
                                        aria-describedby={
                                            errors.total_amount
                                                ? 'total-amount-error'
                                                : undefined
                                        }
                                        required
                                    />
                                    <InputError
                                        id="total-amount-error"
                                        message={errors.total_amount}
                                    />
                                </div>
                                <div className="space-y-2 sm:col-span-2">
                                    <Label htmlFor="bank_id">
                                        Release bank
                                    </Label>
                                    <select
                                        id="bank_id"
                                        value={data.bank_id}
                                        onChange={(event) =>
                                            setData(
                                                'bank_id',
                                                event.target.value,
                                            )
                                        }
                                        aria-invalid={!!errors.bank_id}
                                        aria-describedby={[
                                            'bank-help',
                                            banks.length === 0
                                                ? 'bank-unavailable'
                                                : '',
                                            errors.bank_id ? 'bank-error' : '',
                                        ]
                                            .filter(Boolean)
                                            .join(' ')}
                                        required
                                        className="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive md:text-sm dark:bg-card"
                                    >
                                        <option value="" disabled>
                                            Select a bank
                                        </option>
                                        {banks.map((bank) => (
                                            <option
                                                key={bank.id}
                                                value={bank.id}
                                            >
                                                {bank.bank_name}
                                            </option>
                                        ))}
                                    </select>
                                    <p
                                        id="bank-help"
                                        className="text-xs text-muted-foreground"
                                    >
                                        Select the bank associated with this
                                        release.
                                    </p>
                                    {banks.length === 0 && (
                                        <p
                                            id="bank-unavailable"
                                            className="text-sm text-destructive"
                                        >
                                            No banks are available. Contact an
                                            administrator to set one up.
                                        </p>
                                    )}
                                    <InputError
                                        id="bank-error"
                                        message={errors.bank_id}
                                    />
                                </div>
                            </div>

                            <section
                                aria-labelledby="references-heading"
                                className="space-y-5 border-t pt-6"
                            >
                                <div>
                                    <h2
                                        id="references-heading"
                                        className="text-lg font-semibold"
                                    >
                                        Reference numbers
                                    </h2>
                                    <p className="mt-1 text-sm text-muted-foreground">
                                        Enter the SARO and NCA numbers and their
                                        dates from the notice.
                                    </p>
                                </div>
                                <div className="grid gap-5 sm:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor="saro_number">
                                            SARO number
                                        </Label>
                                        <Input
                                            id="saro_number"
                                            type="text"
                                            placeholder="e.g. SARO-BMB-D-26-0001234"
                                            value={data.saro_number}
                                            onChange={(event) =>
                                                setData(
                                                    'saro_number',
                                                    event.target.value,
                                                )
                                            }
                                            aria-invalid={!!errors.saro_number}
                                            aria-describedby={
                                                errors.saro_number
                                                    ? 'saro-number-error'
                                                    : undefined
                                            }
                                            required
                                        />
                                        <InputError
                                            id="saro-number-error"
                                            message={errors.saro_number}
                                        />
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="nca_number">
                                            NCA number
                                        </Label>
                                        <Input
                                            id="nca_number"
                                            type="text"
                                            placeholder="e.g. NCA-BMB-D-26-0005678"
                                            value={data.nca_number}
                                            onChange={(event) =>
                                                setData(
                                                    'nca_number',
                                                    event.target.value,
                                                )
                                            }
                                            aria-invalid={!!errors.nca_number}
                                            aria-describedby={
                                                errors.nca_number
                                                    ? 'nca-number-error'
                                                    : undefined
                                            }
                                            required
                                        />
                                        <InputError
                                            id="nca-number-error"
                                            message={errors.nca_number}
                                        />
                                    </div>
                                </div>
                                <div className="grid gap-5 sm:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor="saro_date">
                                            SARO date
                                        </Label>
                                        <Input
                                            id="saro_date"
                                            type="date"
                                            value={data.saro_date}
                                            onChange={(event) =>
                                                setData(
                                                    'saro_date',
                                                    event.target.value,
                                                )
                                            }
                                            aria-invalid={!!errors.saro_date}
                                            required
                                        />
                                        <InputError
                                            message={errors.saro_date}
                                        />
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="nca_date">
                                            NCA date
                                        </Label>
                                        <Input
                                            id="nca_date"
                                            type="date"
                                            value={data.nca_date}
                                            onChange={(event) =>
                                                setData(
                                                    'nca_date',
                                                    event.target.value,
                                                )
                                            }
                                            aria-invalid={!!errors.nca_date}
                                            required
                                        />
                                        <InputError message={errors.nca_date} />
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div className="flex flex-col-reverse gap-3 border-t p-5 sm:flex-row sm:justify-end sm:p-6">
                            <Button variant="outline" asChild>
                                <Link href={backHref}>Cancel</Link>
                            </Button>
                            <Button
                                type="submit"
                                disabled={processing || banks.length === 0}
                            >
                                {processing
                                    ? 'Saving transaction...'
                                    : 'Save transaction'}
                                {!processing && (
                                    <ArrowRight aria-hidden="true" />
                                )}
                            </Button>
                        </div>
                    </form>

                    <aside className="rounded-xl border bg-muted/30 p-5 sm:p-6">
                        <div className="flex items-center gap-2">
                            <FileText
                                className="size-5 text-muted-foreground"
                                aria-hidden="true"
                            />
                            <h2 className="font-semibold">After saving</h2>
                        </div>
                        <p className="mt-4 text-sm text-muted-foreground">
                            You can review the saved transaction details.
                            {type
                                ? ' For LGSF, you can then allocate funds to places and projects.'
                                : ' This release does not require LGU or project allocation.'}
                        </p>
                    </aside>
                </div>
            </div>
        </>
    );
}
