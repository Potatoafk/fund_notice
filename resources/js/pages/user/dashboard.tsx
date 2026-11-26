import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowRight,
    ChartNoAxesCombined,
    FilePlus2,
    Layers,
    ReceiptText,
} from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { index as transactionsIndex } from '@/routes/receiving-transactions';
import { show as releaseShow } from '@/routes/releases';
import { types as lgsfTypes } from '@/routes/releases/lgsf';
import { index as reportsIndex } from '@/routes/reports';

type Release = {
    id: number;
    release_name: string;
};

function releaseDescription(name: string): string {
    if (name === 'LGSF') {
        return 'Record a transaction and allocate funds to LGUs and projects.';
    }

    if (['NTA', 'PGF', 'SSNT'].includes(name)) {
        return 'Record a direct transaction without LGU or project allocation.';
    }

    return 'Open this release to continue.';
}

export default function UserDashboard() {
    const { releases, auth } = usePage<{ releases: Release[] }>().props;

    return (
        <>
            <Head title="Dashboard" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <header className="flex flex-wrap items-end justify-between gap-4">
                    <div className="min-w-0">
                        <p className="text-sm font-medium text-muted-foreground">
                            Fund workspace
                        </p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight break-words">
                            Welcome back, {auth.user.name}
                        </h1>
                        <p className="mt-2 text-muted-foreground">
                            Start a transaction or continue working with your
                            recorded funds.
                        </p>
                    </div>
                    <Button asChild variant="outline">
                        <Link href={transactionsIndex()}>
                            <ReceiptText aria-hidden="true" />
                            View transactions
                        </Link>
                    </Button>
                </header>

                <div className="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
                    <div className="min-w-0 space-y-6">
                        <section
                            aria-labelledby="releases-heading"
                            className="rounded-xl border bg-card p-5 sm:p-6"
                        >
                            <div className="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <div className="flex items-center gap-2">
                                        <FilePlus2
                                            className="size-5 text-muted-foreground"
                                            aria-hidden="true"
                                        />
                                        <h2
                                            id="releases-heading"
                                            className="text-lg font-semibold"
                                        >
                                            Start a fund transaction
                                        </h2>
                                    </div>
                                    <p className="mt-2 text-sm text-muted-foreground">
                                        Choose a release to get started.
                                    </p>
                                </div>
                                <Badge variant="secondary">
                                    {releases.length}{' '}
                                    {releases.length === 1
                                        ? 'release'
                                        : 'releases'}
                                </Badge>
                            </div>

                            {releases.length === 0 ? (
                                <p className="mt-6 rounded-lg border border-dashed p-4 text-sm text-muted-foreground">
                                    No releases are available. Contact an
                                    administrator to set them up.
                                </p>
                            ) : (
                                <div className="mt-5 grid gap-3 sm:grid-cols-2">
                                    {releases.map((release) => {
                                        const href =
                                            release.release_name === 'LGSF'
                                                ? lgsfTypes()
                                                : releaseShow(
                                                      release.release_name.toLowerCase(),
                                                  );

                                        return (
                                            <Link
                                                key={release.id}
                                                href={href}
                                                className="group flex min-w-0 flex-col rounded-lg border bg-background p-4 outline-none hover:border-primary/50 hover:bg-muted/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background motion-safe:transition-colors"
                                            >
                                                <div className="flex items-start justify-between gap-3">
                                                    <h3 className="font-semibold break-words">
                                                        {release.release_name}
                                                    </h3>
                                                    <ArrowRight
                                                        className="size-4 shrink-0 text-muted-foreground"
                                                        aria-hidden="true"
                                                    />
                                                </div>
                                                <p className="mt-2 flex-1 text-sm text-muted-foreground">
                                                    {releaseDescription(
                                                        release.release_name,
                                                    )}
                                                </p>
                                                <span className="mt-4 text-sm font-medium">
                                                    Open release
                                                </span>
                                            </Link>
                                        );
                                    })}
                                </div>
                            )}
                        </section>

                        <section aria-labelledby="quick-access-heading">
                            <div>
                                <h2
                                    id="quick-access-heading"
                                    className="text-lg font-semibold"
                                >
                                    Quick access
                                </h2>
                                <p className="mt-1 text-sm text-muted-foreground">
                                    Find existing work and upcoming tools.
                                </p>
                            </div>
                            <div className="mt-4 grid gap-3 sm:grid-cols-2">
                                <Link
                                    href={transactionsIndex()}
                                    className="flex min-w-0 items-start gap-3 rounded-xl border bg-card p-4 outline-none hover:bg-muted/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background motion-safe:transition-colors"
                                >
                                    <ReceiptText
                                        className="mt-0.5 size-5 shrink-0 text-muted-foreground"
                                        aria-hidden="true"
                                    />
                                    <div className="min-w-0 flex-1">
                                        <h3 className="font-semibold">
                                            Fund transactions
                                        </h3>
                                        <p className="mt-1 text-sm text-muted-foreground">
                                            Review recorded transactions and
                                            their allocations.
                                        </p>
                                    </div>
                                    <ArrowRight
                                        className="mt-0.5 size-4 shrink-0 text-muted-foreground"
                                        aria-hidden="true"
                                    />
                                </Link>
                                <Link
                                    href={reportsIndex()}
                                    className="flex min-w-0 items-start gap-3 rounded-xl border bg-card p-4 outline-none hover:bg-muted/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background motion-safe:transition-colors"
                                >
                                    <ChartNoAxesCombined
                                        className="mt-0.5 size-5 shrink-0 text-muted-foreground"
                                        aria-hidden="true"
                                    />
                                    <div className="min-w-0 flex-1">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <h3 className="font-semibold">
                                                Reports
                                            </h3>
                                            <Badge variant="secondary">
                                                Coming soon
                                            </Badge>
                                        </div>
                                        <p className="mt-1 text-sm text-muted-foreground">
                                            Reporting is not available yet.
                                        </p>
                                    </div>
                                    <ArrowRight
                                        className="mt-0.5 size-4 shrink-0 text-muted-foreground"
                                        aria-hidden="true"
                                    />
                                </Link>
                            </div>
                        </section>
                    </div>

                    <aside
                        aria-labelledby="workflow-heading"
                        className="rounded-xl border bg-muted/30 p-5 sm:p-6"
                    >
                        <div className="flex items-center gap-2">
                            <Layers
                                className="size-5 text-muted-foreground"
                                aria-hidden="true"
                            />
                            <h2 id="workflow-heading" className="font-semibold">
                                How to get started
                            </h2>
                        </div>
                        <ol className="mt-5 space-y-5">
                            <li className="flex gap-3">
                                <span
                                    className="flex size-6 shrink-0 items-center justify-center rounded-full border bg-background text-xs font-medium"
                                    aria-hidden="true"
                                >
                                    1
                                </span>
                                <div>
                                    <h3 className="text-sm font-medium">
                                        Choose a release
                                    </h3>
                                    <p className="mt-1 text-sm text-muted-foreground">
                                        Select the release for the funds you
                                        received.
                                    </p>
                                </div>
                            </li>
                            <li className="flex gap-3">
                                <span
                                    className="flex size-6 shrink-0 items-center justify-center rounded-full border bg-background text-xs font-medium"
                                    aria-hidden="true"
                                >
                                    2
                                </span>
                                <div>
                                    <h3 className="text-sm font-medium">
                                        Record the transaction
                                    </h3>
                                    <p className="mt-1 text-sm text-muted-foreground">
                                        Enter the fund, reference, amount, and
                                        bank details.
                                    </p>
                                </div>
                            </li>
                            <li className="flex gap-3">
                                <span
                                    className="flex size-6 shrink-0 items-center justify-center rounded-full border bg-background text-xs font-medium"
                                    aria-hidden="true"
                                >
                                    3
                                </span>
                                <div>
                                    <h3 className="text-sm font-medium">
                                        Allocate LGSF funds
                                    </h3>
                                    <p className="mt-1 text-sm text-muted-foreground">
                                        For LGSF, add places, branches, and
                                        project amounts after saving.
                                    </p>
                                </div>
                            </li>
                        </ol>
                        <p className="mt-5 border-t pt-4 text-xs text-muted-foreground">
                            NTA, PGF, and SSNT do not require LGU or project
                            allocation.
                        </p>
                    </aside>
                </div>
            </div>
        </>
    );
}

UserDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
};
