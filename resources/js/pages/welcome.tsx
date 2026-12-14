import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, Check, ShieldCheck, Sparkles } from 'lucide-react';
import {
    dashboard as adminDashboard,
    login as adminLogin,
} from '@/routes/admin';
import { dashboard, login, register } from '@/routes';

const features = [
    {
        title: 'Clear by design',
        description:
            'Keep every important detail easy to find, understand, and act on.',
    },
    {
        title: 'Built for momentum',
        description:
            'Spend less time managing busywork and more time moving forward.',
    },
    {
        title: 'Ready when you are',
        description:
            'A focused workspace that grows with your team and your goals.',
    },
];

export default function Welcome() {
    const { auth } = usePage().props;
    const dashboardHref =
        auth.guard === 'admin' ? adminDashboard() : dashboard();

    return (
        <>
            <Head title="Welcome" />
            <div className="min-h-screen bg-background text-foreground">
                <header className="border-b border-border/70">
                    <div className="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8">
                        <Link
                            href="/"
                            className="flex items-center gap-2 font-semibold tracking-tight"
                        >
                            <span className="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground">
                                <Sparkles
                                    className="size-4"
                                    aria-hidden="true"
                                />
                            </span>
                            <span>Fund Notice</span>
                        </Link>

                        <nav
                            className="flex items-center gap-2 text-sm"
                            aria-label="Main navigation"
                        >
                            {auth.user ? (
                                <Link
                                    href={dashboardHref}
                                    className="rounded-lg bg-primary px-4 py-2 font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    Open dashboard
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={adminLogin()}
                                        className="hidden rounded-lg px-4 py-2 font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring sm:inline-flex"
                                    >
                                        Admin portal
                                    </Link>
                                    <Link
                                        href={login()}
                                        className="rounded-lg px-4 py-2 font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                    >
                                        Sign in
                                    </Link>
                                    <Link
                                        href={register()}
                                        className="rounded-lg bg-primary px-4 py-2 font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                    >
                                        Get started
                                    </Link>
                                </>
                            )}
                        </nav>
                    </div>
                </header>

                <main>
                    <section className="relative overflow-hidden">
                        <div className="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,var(--color-primary)_0,transparent_32%)] opacity-[0.08]" />
                        <div className="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:px-8 lg:py-28">
                            <div>
                                <div className="mb-6 inline-flex items-center gap-2 rounded-full border border-border bg-muted/50 px-3 py-1 text-sm text-muted-foreground">
                                    <ShieldCheck
                                        className="size-4 text-primary"
                                        aria-hidden="true"
                                    />
                                    A calmer way to stay on top of funds
                                </div>
                                <h1 className="max-w-3xl text-4xl font-semibold tracking-tight text-balance sm:text-6xl">
                                    Make every financial notice feel simple.
                                </h1>
                                <p className="mt-6 max-w-xl text-lg leading-8 text-muted-foreground">
                                    Fund Notice brings your financial updates
                                    into one clear, dependable workspace, so
                                    your next decision is always within reach.
                                </p>
                                <div className="mt-8 flex flex-col gap-3 sm:flex-row">
                                    <Link
                                        href={
                                            auth.user
                                                ? dashboardHref
                                                : register()
                                        }
                                        className="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                    >
                                        {auth.user
                                            ? 'Open dashboard'
                                            : 'Start for free'}
                                        <ArrowRight
                                            className="size-4"
                                            aria-hidden="true"
                                        />
                                    </Link>
                                    <a
                                        href="#features"
                                        className="inline-flex items-center justify-center rounded-lg border border-border px-5 py-3 font-medium transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                    >
                                        See how it works
                                    </a>
                                </div>
                                <p className="mt-5 text-sm text-muted-foreground">
                                    No complicated setup. Just a clearer place
                                    to begin.
                                </p>
                            </div>

                            <div className="relative">
                                <div className="absolute -inset-4 rounded-3xl bg-primary/10 blur-2xl" />
                                <div className="relative rounded-3xl border border-border bg-card p-5 shadow-xl shadow-primary/5 sm:p-7">
                                    <div className="flex items-center justify-between border-b border-border pb-5">
                                        <div>
                                            <p className="text-sm text-muted-foreground">
                                                This month
                                            </p>
                                            <p className="mt-1 text-2xl font-semibold tracking-tight">
                                                Financial overview
                                            </p>
                                        </div>
                                        <span className="rounded-full bg-primary/10 px-3 py-1 text-xs font-medium text-primary">
                                            On track
                                        </span>
                                    </div>
                                    <div className="grid gap-3 py-5 sm:grid-cols-2">
                                        <div className="rounded-2xl bg-muted/70 p-4">
                                            <p className="text-sm text-muted-foreground">
                                                Total notices
                                            </p>
                                            <p className="mt-2 text-3xl font-semibold">
                                                24
                                            </p>
                                        </div>
                                        <div className="rounded-2xl bg-primary p-4 text-primary-foreground">
                                            <p className="text-sm opacity-80">
                                                Resolved
                                            </p>
                                            <p className="mt-2 text-3xl font-semibold">
                                                18
                                            </p>
                                        </div>
                                    </div>
                                    <div className="space-y-3">
                                        {[80, 62, 92].map((width, index) => (
                                            <div
                                                key={width}
                                                className="flex items-center gap-3"
                                            >
                                                <span className="size-2 rounded-full bg-primary" />
                                                <div className="h-2 flex-1 overflow-hidden rounded-full bg-muted">
                                                    <div
                                                        className="h-full rounded-full bg-primary"
                                                        style={{
                                                            width: `${width}%`,
                                                        }}
                                                    />
                                                </div>
                                                <span className="w-8 text-right text-xs text-muted-foreground">
                                                    {index + 1}Q
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section
                        id="features"
                        className="border-t border-border/70 bg-muted/30"
                    >
                        <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                            <div className="max-w-2xl">
                                <p className="text-sm font-medium text-primary">
                                    Why Fund Notice
                                </p>
                                <h2 className="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">
                                    Everything you need, without the noise.
                                </h2>
                            </div>
                            <div className="mt-12 grid gap-6 md:grid-cols-3">
                                {features.map((feature) => (
                                    <article
                                        key={feature.title}
                                        className="rounded-2xl border border-border bg-card p-6"
                                    >
                                        <div className="flex size-9 items-center justify-center rounded-full bg-primary/10 text-primary">
                                            <Check
                                                className="size-4"
                                                aria-hidden="true"
                                            />
                                        </div>
                                        <h3 className="mt-5 font-semibold">
                                            {feature.title}
                                        </h3>
                                        <p className="mt-2 text-sm leading-6 text-muted-foreground">
                                            {feature.description}
                                        </p>
                                    </article>
                                ))}
                            </div>
                        </div>
                    </section>
                </main>

                <footer className="border-t border-border/70">
                    <div className="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-6 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between lg:px-8">
                        <p>© {new Date().getFullYear()} Fund Notice</p>
                        <p>Built for clarity.</p>
                    </div>
                </footer>
            </div>
        </>
    );
}
