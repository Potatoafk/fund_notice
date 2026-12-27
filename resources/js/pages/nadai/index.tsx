import { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { print as printNadai } from '@/routes/nadai';

type Place = {
    id: number;
    transaction_id: number;
    batch_number: string | null;
    fund_number: string;
    release: string;
    release_type: string | null;
    place: string;
    amount: string;
};

type Props = {
    places: {
        data: Place[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
};

const currency = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

export default function NadaiIndex({ places }: Props) {
    const [selected, setSelected] = useState<number[]>([]);
    const [printing, setPrinting] = useState(false);
    const [error, setError] = useState<string | null>(null);

    async function openPdf() {
        const preview = window.open('', '_blank');
        if (!preview) {
            setError('Allow pop-ups to open the PDF preview.');
            return;
        }

        setPrinting(true);
        setError(null);
        try {
            const token = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
            const response = await fetch(printNadai.url(), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': token ? decodeURIComponent(token[1]) : '',
                },
                body: JSON.stringify({ ids: selected }),
            });

            if (!response.ok || response.redirected) {
                if (response.status === 422) {
                    const body: { message?: string } = await response.json();
                    throw new Error(
                        body.message ?? 'Unable to generate the PDF.',
                    );
                }
                throw new Error(
                    'Unable to generate the PDF. Check your session and try again.',
                );
            }
            if (
                !response.headers
                    .get('Content-Type')
                    ?.includes('application/pdf')
            ) {
                throw new Error(
                    'The server did not return a PDF. Check your session and try again.',
                );
            }

            preview.location.href = URL.createObjectURL(await response.blob());
        } catch (caught) {
            preview.close();
            setError(
                caught instanceof Error
                    ? caught.message
                    : 'Unable to generate the PDF.',
            );
        } finally {
            setPrinting(false);
        }
    }

    return (
        <>
            <Head title="Print NADAI" />
            <div className="flex flex-col gap-4 p-4 md:p-8">
                <header>
                    <h1 className="text-2xl font-semibold">
                        Print NADAI drafts
                    </h1>
                    <p className="mt-2 text-sm text-muted-foreground">
                        Select saved place allocations. Each selected place gets
                        one draft notice of up to two pages. Open the PDF to
                        review and print it. Direct releases without saved place
                        allocations are not listed yet.
                    </p>
                </header>
                <div className="flex flex-wrap items-center gap-3">
                    <Button
                        disabled={selected.length === 0 || printing}
                        onClick={openPdf}
                    >
                        {printing
                            ? 'Generating...'
                            : `Open PDF (${selected.length} selected)`}
                    </Button>
                    <span className="text-sm text-muted-foreground">
                        {places.total} saved places. Selection applies to this
                        page only.
                    </span>
                </div>
                {error && (
                    <p role="alert" className="text-sm text-destructive">
                        {error}
                    </p>
                )}
                <div className="overflow-x-auto rounded-md border">
                    <table className="w-full min-w-max text-left text-sm">
                        <thead className="bg-muted">
                            <tr>
                                <th className="p-3">
                                    <Checkbox
                                        aria-label="Select all places on this page"
                                        checked={
                                            places.data.length > 0 &&
                                            selected.length ===
                                                places.data.length
                                        }
                                        onCheckedChange={(checked) =>
                                            setSelected(
                                                checked === true
                                                    ? places.data.map(
                                                          (place) => place.id,
                                                      )
                                                    : [],
                                            )
                                        }
                                        disabled={places.data.length === 0}
                                    />
                                </th>
                                <th className="p-3">Transaction / batch</th>
                                <th className="p-3">Release</th>
                                <th className="p-3">Fund number</th>
                                <th className="p-3">Place</th>
                                <th className="p-3 text-right">Allocation</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y">
                            {places.data.map((place) => (
                                <tr key={place.id}>
                                    <td className="p-3">
                                        <Checkbox
                                            aria-label={`Select ${place.place}, transaction ${place.transaction_id}`}
                                            checked={selected.includes(
                                                place.id,
                                            )}
                                            onCheckedChange={(checked) =>
                                                setSelected((current) =>
                                                    checked === true
                                                        ? [...current, place.id]
                                                        : current.filter(
                                                              (id) =>
                                                                  id !==
                                                                  place.id,
                                                          ),
                                                )
                                            }
                                        />
                                    </td>
                                    <td className="p-3">
                                        #{place.transaction_id} /{' '}
                                        {place.batch_number ?? '—'}
                                    </td>
                                    <td className="p-3">
                                        {place.release}
                                        {place.release_type
                                            ? ` / ${place.release_type}`
                                            : ''}
                                    </td>
                                    <td className="p-3">{place.fund_number}</td>
                                    <td className="p-3">{place.place}</td>
                                    <td className="p-3 text-right">
                                        {currency.format(Number(place.amount))}
                                    </td>
                                </tr>
                            ))}
                            {places.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={6}
                                        className="p-4 text-muted-foreground"
                                    >
                                        No saved place allocations yet.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
                {places.last_page > 1 && (
                    <div className="flex items-center gap-3 text-sm">
                        {places.prev_page_url && (
                            <Link
                                href={places.prev_page_url}
                                className="underline"
                            >
                                Previous
                            </Link>
                        )}
                        <span>
                            Page {places.current_page} of {places.last_page}
                        </span>
                        {places.next_page_url && (
                            <Link
                                href={places.next_page_url}
                                className="underline"
                            >
                                Next
                            </Link>
                        )}
                    </div>
                )}
            </div>
        </>
    );
}
