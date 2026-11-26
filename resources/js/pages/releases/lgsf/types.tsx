import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, ArrowRight, Layers } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { shared, types as lgsfTypes } from '@/routes/releases/lgsf';

type ReleaseType = {
    id: number;
    name: string;
};

type Props = {
    release: {
        id: number;
        name: string;
    };
    types: ReleaseType[];
};

export default function LgsfTypes({ release, types }: Props) {
    return (
        <>
            <Head title={`${release.name} release types`} />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <header>
                    <Link
                        href={dashboard()}
                        className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-ring"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        Back to dashboard
                    </Link>
                    <p className="mt-6 text-sm font-medium text-primary">
                        {release.name} release
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Choose an LGSF type
                    </h1>
                    <p className="mt-2 max-w-2xl text-muted-foreground">
                        Select the type on your fund notice to start recording
                        the transaction.
                    </p>
                </header>

                <div className="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
                    <section
                        aria-labelledby="types-heading"
                        className="min-w-0 rounded-xl border bg-card p-5 sm:p-6"
                    >
                        <div className="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2
                                    id="types-heading"
                                    className="text-lg font-semibold"
                                >
                                    Available types
                                </h2>
                                <p className="mt-1 text-sm text-muted-foreground">
                                    Choose one to open its fund notice form.
                                </p>
                            </div>
                            <Badge variant="secondary">
                                {types.length}{' '}
                                {types.length === 1 ? 'type' : 'types'}
                            </Badge>
                        </div>

                        {types.length === 0 ? (
                            <p className="mt-5 rounded-lg border border-dashed p-4 text-sm text-muted-foreground">
                                No LGSF types are available. Contact an
                                administrator to set them up.
                            </p>
                        ) : (
                            <div className="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                {types.map((type) => (
                                    <Link
                                        key={type.id}
                                        href={shared(type.name.toLowerCase())}
                                        className="group flex min-w-0 items-center justify-between gap-3 rounded-lg border bg-background p-4 outline-none hover:border-primary/50 hover:bg-muted/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background motion-safe:transition-colors"
                                    >
                                        <div className="min-w-0">
                                            <h3 className="font-semibold break-words">
                                                {type.name}
                                            </h3>
                                            <p className="mt-1 text-sm text-muted-foreground">
                                                Start a fund notice
                                            </p>
                                        </div>
                                        <ArrowRight
                                            className="size-4 shrink-0 text-muted-foreground"
                                            aria-hidden="true"
                                        />
                                    </Link>
                                ))}
                            </div>
                        )}
                    </section>

                    <aside className="rounded-xl border bg-muted/30 p-5 sm:p-6">
                        <div className="flex items-center gap-2">
                            <Layers
                                className="size-5 text-muted-foreground"
                                aria-hidden="true"
                            />
                            <h2 className="font-semibold">
                                What happens next?
                            </h2>
                        </div>
                        <ol className="mt-4 list-inside list-decimal space-y-3 text-sm text-muted-foreground">
                            <li>Enter and save the fund notice details.</li>
                            <li>Review the saved transaction.</li>
                            <li>
                                Allocate funds to places and projects when
                                ready.
                            </li>
                        </ol>
                    </aside>
                </div>
            </div>
        </>
    );
}

LgsfTypes.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'LGSF types', href: lgsfTypes() },
    ],
};
