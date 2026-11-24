import { FormEventHandler } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft, Calendar, HelpCircle } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type BankOption = {
    id: number;
    bank_name: string;
};

type Props = {
    releaseName: string;
    type: string;
    release?: {
        id: number;
        name: string;
    };
    releaseType?: {
        id: number;
        name: string;
    };
    fundNumbers?: string[];
    banks?: BankOption[];
    defaultDate?: string;
};

export default function LgsfSharedType({
    releaseName,
    type,
    release,
    releaseType,
    fundNumbers = [],
    banks = [],
    defaultDate,
}: Props) {
    const today = defaultDate || new Date().toISOString().split('T')[0];

    const { data, setData, post, processing, errors } = useForm({
        batch_number: '',
        total_amount: '',
        fund_number: '',
        bank_id: banks.length > 0 ? String(banks[0].id) : '',
        transaction_date: today,
        saro_number: '',
        nca_number: '',
        release_id: release ? String(release.id) : '',
        release_type_id: releaseType ? String(releaseType.id) : '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post('/receiving-transactions');
    };

    return (
        <>
            <Head title={`${releaseName} ${type} - New Fund Notice`} />

            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <Link
                        href="/releases/lgsf/types"
                        className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        Back to LGSF types
                    </Link>

                    <div className="mt-4">
                        <p className="text-sm font-medium text-primary">
                            {releaseName} Release
                        </p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                            {type} Fund Notice
                        </h1>
                        <p className="mt-2 text-muted-foreground">
                            Fill out the fund receipt information below to record this notice.
                        </p>
                    </div>
                </div>

                <div className="max-w-3xl rounded-xl border border-border bg-card p-6 md:p-8 shadow-xs">
                    <form onSubmit={submit} className="space-y-6">
                        {/* Hidden release identifiers */}
                        <input type="hidden" name="release_id" value={data.release_id} />
                        <input type="hidden" name="release_type_id" value={data.release_type_id} />

                        {/* Row 1: Batch No. & Amount */}
                        <div className="grid gap-6 sm:grid-cols-2">
                            <div className="space-y-2">
                                <Label htmlFor="batch_number">Batch No.</Label>
                                <Input
                                    id="batch_number"
                                    type="text"
                                    placeholder="Enter batch number..."
                                    value={data.batch_number}
                                    onChange={(e) => setData('batch_number', e.target.value)}
                                    autoFocus
                                />
                                <InputError message={errors.batch_number} />
                            </div>

                            <div className="space-y-2">
                                <Label htmlFor="total_amount">Amount (PHP)</Label>
                                <Input
                                    id="total_amount"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    placeholder="0.00"
                                    value={data.total_amount}
                                    onChange={(e) => setData('total_amount', e.target.value)}
                                    required
                                />
                                <InputError message={errors.total_amount} />
                            </div>
                        </div>

                        {/* Row 2: Fund Number (Input + Dropdown) & Bank Dropdown */}
                        <div className="grid gap-6 sm:grid-cols-2">
                            <div className="space-y-2">
                                <div className="flex items-center justify-between">
                                    <Label htmlFor="fund_number">Fund Number</Label>
                                    <span className="text-xs text-muted-foreground flex items-center gap-1">
                                        <HelpCircle className="size-3" />
                                        Pick or type new
                                    </span>
                                </div>
                                <div className="relative">
                                    <Input
                                        id="fund_number"
                                        list="fund-number-options"
                                        type="text"
                                        placeholder="Type or pick existing fund #..."
                                        value={data.fund_number}
                                        onChange={(e) => setData('fund_number', e.target.value)}
                                        required
                                    />
                                    <datalist id="fund-number-options">
                                        {fundNumbers.map((fn) => (
                                            <option key={fn} value={fn}>
                                                {fn}
                                            </option>
                                        ))}
                                    </datalist>
                                </div>
                                <InputError message={errors.fund_number} />
                            </div>

                            <div className="space-y-2">
                                <Label htmlFor="bank_id">Bank</Label>
                                <select
                                    id="bank_id"
                                    value={data.bank_id}
                                    onChange={(e) => setData('bank_id', e.target.value)}
                                    required
                                    className="border-input focus-visible:border-ring focus-visible:ring-ring/50 flex h-9 w-full rounded-md border bg-transparent px-3 py-1 text-base shadow-xs outline-none transition-[color,box-shadow] focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50 md:text-sm dark:bg-card"
                                >
                                    <option value="" disabled>
                                        Select a bank...
                                    </option>
                                    {banks.map((bank) => (
                                        <option key={bank.id} value={bank.id}>
                                            {bank.bank_name}
                                        </option>
                                    ))}
                                </select>
                                <InputError message={errors.bank_id} />
                            </div>
                        </div>

                        {/* Row 3: Transaction Date */}
                        <div className="space-y-2">
                            <Label htmlFor="transaction_date" className="flex items-center gap-1.5">
                                <Calendar className="size-4 text-muted-foreground" />
                                Transaction Date
                            </Label>
                            <Input
                                id="transaction_date"
                                type="date"
                                value={data.transaction_date}
                                onChange={(e) => setData('transaction_date', e.target.value)}
                                required
                            />
                            <p className="text-xs text-muted-foreground">
                                Set to today by default, but can be adjusted for past notices.
                            </p>
                            <InputError message={errors.transaction_date} />
                        </div>

                        {/* Row 4: SARO Number */}
                        <div className="space-y-2">
                            <Label htmlFor="saro_number">SARO Number</Label>
                            <Input
                                id="saro_number"
                                type="text"
                                placeholder="Enter SARO number (e.g., SARO-BMB-D-26-0001234)..."
                                value={data.saro_number}
                                onChange={(e) => setData('saro_number', e.target.value)}
                                required
                            />
                            <InputError message={errors.saro_number} />
                        </div>

                        {/* Row 5: NCA Number */}
                        <div className="space-y-2">
                            <Label htmlFor="nca_number">NCA Number</Label>
                            <Input
                                id="nca_number"
                                type="text"
                                placeholder="Enter NCA number (e.g., NCA-BMB-D-26-0005678)..."
                                value={data.nca_number}
                                onChange={(e) => setData('nca_number', e.target.value)}
                                required
                            />
                            <InputError message={errors.nca_number} />
                        </div>

                        {/* Form Actions */}
                        <div className="flex items-center justify-end gap-3 pt-4 border-t border-border">
                            <Link
                                href="/releases/lgsf/types"
                                className="inline-flex h-9 items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium shadow-xs hover:bg-accent hover:text-accent-foreground"
                            >
                                Cancel
                            </Link>
                            <Button type="submit" disabled={processing}>
                                {processing ? 'Submitting...' : 'Proceed to Next Step'}
                            </Button>
                        </div>
                    </form>
                </div>
            </div>
        </>
    );
}

LgsfSharedType.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'LGSF types', href: '/releases/lgsf/types' },
    ],
};
