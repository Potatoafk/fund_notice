import { Head } from '@inertiajs/react';
import { ArrowUpRight, Bell, Clock3 } from 'lucide-react';
import { dashboard } from '@/routes';

export default function UserDashboard() {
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
