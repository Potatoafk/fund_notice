import { Head, Link, useForm } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { show } from '@/routes/receiving-transactions';
import { update } from '@/routes/receiving-transactions/allocations/notice';

type Props = {
    transaction: {
        id: number;
        saro_date: string | null;
        nca_date: string | null;
        is_nta: boolean;
    };
    allocation: {
        id: number;
        purpose: string | null;
        places: {
            id: number;
            name: string | null;
            ada_number: string | null;
            value_date: string | null;
            notice_date: string | null;
            covered_month: string | null;
        }[];
    };
};

export default function NoticeDetails({ transaction, allocation }: Props) {
    const { data, setData, put, processing, errors } = useForm({
        saro_date: transaction.saro_date ?? '',
        nca_date: transaction.nca_date ?? '',
        purpose: allocation.purpose ?? '',
        places: allocation.places.map((place) => ({
            id: place.id,
            ada_number: place.ada_number ?? '',
            value_date: place.value_date ?? '',
            notice_date: place.notice_date ?? '',
            covered_month: place.covered_month ?? '',
        })),
    });

    return (
        <>
            <Head title="Edit notice details" />
            <form
                className="space-y-6 p-4 md:p-8"
                onSubmit={(event) => {
                    event.preventDefault();
                    put(update.url([transaction.id, allocation.id]));
                }}
            >
                <header>
                    <Link
                        href={show(transaction.id)}
                        className="text-sm text-muted-foreground hover:text-foreground"
                    >
                        ← Back to transaction
                    </Link>
                    <h1 className="mt-4 text-3xl font-semibold">
                        Edit notice details
                    </h1>
                    <p className="mt-2 text-sm text-muted-foreground">
                        SARO and NCA dates apply to the whole transaction.
                        Purpose applies to this allocation.
                    </p>
                </header>
                {Object.keys(errors).length > 0 && (
                    <div
                        role="alert"
                        className="rounded-lg border border-destructive p-4 text-sm text-destructive"
                    >
                        {Object.values(errors).map((error, index) => (
                            <p key={index}>{error}</p>
                        ))}
                    </div>
                )}
                <div className="grid gap-4 sm:grid-cols-2">
                    <div className="space-y-2">
                        <Label htmlFor="saro-date">SARO date</Label>
                        <Input
                            id="saro-date"
                            type="date"
                            required
                            value={data.saro_date}
                            onChange={(event) =>
                                setData('saro_date', event.target.value)
                            }
                        />
                    </div>
                    <div className="space-y-2">
                        <Label htmlFor="nca-date">NCA date</Label>
                        <Input
                            id="nca-date"
                            type="date"
                            required
                            value={data.nca_date}
                            onChange={(event) =>
                                setData('nca_date', event.target.value)
                            }
                        />
                    </div>
                </div>
                <div className="space-y-2">
                    <Label htmlFor="purpose">Purpose</Label>
                    <textarea
                        id="purpose"
                        className="min-h-24 w-full rounded-md border border-input bg-background p-3"
                        required
                        maxLength={5000}
                        value={data.purpose}
                        onChange={(event) =>
                            setData('purpose', event.target.value)
                        }
                    />
                </div>
                {data.places.map((place, index) => (
                    <fieldset
                        key={place.id}
                        className="space-y-4 rounded-xl border p-5"
                    >
                        <legend className="px-1 font-semibold">
                            {allocation.places[index].name ??
                                `Place #${place.id}`}
                        </legend>
                        <div className="grid gap-4 sm:grid-cols-2">
                            {(
                                [
                                    ['ada_number', 'ADA number', 'text'],
                                    ['value_date', 'Value date', 'date'],
                                    ['notice_date', 'Notice date', 'date'],
                                    ...(transaction.is_nta
                                        ? [
                                              [
                                                  'covered_month',
                                                  'Covered month',
                                                  'month',
                                              ] as const,
                                          ]
                                        : []),
                                ] as const
                            ).map(([field, label, type]) => (
                                <div key={field} className="space-y-2">
                                    <Label htmlFor={`${field}-${place.id}`}>
                                        {label}
                                    </Label>
                                    <Input
                                        id={`${field}-${place.id}`}
                                        type={type}
                                        required
                                        value={place[field]}
                                        onChange={(event) =>
                                            setData(
                                                'places',
                                                data.places.map((item) =>
                                                    item.id === place.id
                                                        ? {
                                                              ...item,
                                                              [field]:
                                                                  event.target
                                                                      .value,
                                                          }
                                                        : item,
                                                ),
                                            )
                                        }
                                    />
                                </div>
                            ))}
                        </div>
                    </fieldset>
                ))}
                <Button
                    type="submit"
                    disabled={processing || data.places.length === 0}
                >
                    {processing ? 'Saving…' : 'Save notice details'}
                </Button>
            </form>
        </>
    );
}
