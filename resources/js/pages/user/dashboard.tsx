import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowUpRight, Bell, Clock3 } from 'lucide-react';
import { dashboard } from '@/routes';

type Release = {
    id: number;
    release_name: string;
};

export default function UserDashboard() {
    const { releases } = usePage<{ releases: Release[] }>().props;

    return (
        <>
            <Head title="Dashboard" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Your workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Welcome back
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Here is the latest activity from your fund notices.
                    </p>
                </div>

                <div className="grid gap-4 md:grid-cols-2">
                    <div className="rounded-xl border border-border bg-card p-6">
                        <Bell
                            className="size-5 text-primary"
                            aria-hidden="true"
                        />
                        <p className="mt-6 text-sm text-muted-foreground">
                            New notices
                        </p>
                        <p className="mt-1 text-3xl font-semibold">8</p>
                        <button className="mt-5 inline-flex items-center gap-1 text-sm font-medium text-primary">
                            View notices
                            <ArrowUpRight
                                className="size-4"
                                aria-hidden="true"
                            />
                        </button>
                    </div>

                    <section>
                        <div>
                            <p className="text-sm font-medium text-primary">
                                Releases
                            </p>
                            <h2 className="mt-1 text-2xl font-semibold">
                                Select a release
                            </h2>
                        </div>
                        <div className="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {releases.map((release) => {
                                const releaseSlug =
                                    release.release_name.toLowerCase();
                                const href =
                                    release.release_name === 'LGSF'
                                        ? '/releases/lgsf/types'
                                        : `/releases/${releaseSlug}`;

                                return (
                                    <Link
                                        key={release.id}
                                        href={href}
                                        className="group rounded-xl border border-border bg-card p-5 transition-colors hover:border-primary/50 hover:bg-muted/40"
                                    >
                                        <div className="flex items-center justify-between">
                                            <h3 className="text-lg font-semibold">
                                                {release.release_name}
                                            </h3>
                                            <ArrowUpRight
                                                className="size-5 text-muted-foreground transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                                                aria-hidden="true"
                                            />
                                        </div>
                                        <p className="mt-2 text-sm text-muted-foreground">
                                            Open release
                                        </p>
                                    </Link>
                                );
                            })}
                        </div>
                    </section>
                    <div className="rounded-xl border border-border bg-card p-6">
                        <Clock3
                            className="size-5 text-primary"
                            aria-hidden="true"
                        />
                        <p className="mt-6 text-sm text-muted-foreground">
                            Last updated
                        </p>
                        <p className="mt-1 text-3xl font-semibold">Today</p>
                        <p className="mt-5 text-sm text-muted-foreground">
                            Your account is up to date.
                        </p>
                    </div>
                </div>
            </div>
        </>
    );
}

UserDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
};
