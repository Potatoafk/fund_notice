import { Head } from '@inertiajs/react';
import { BarChart3 } from 'lucide-react';

export default function UserReports() {
    return (
        <>
            <Head title="Reports" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Reports
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Export filtered transaction data and review activity.
                    </p>
                </div>
                <div className="flex min-h-64 flex-col items-center justify-center rounded-xl border border-dashed border-border bg-card p-6 text-center">
                    <BarChart3
                        className="size-8 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <h2 className="mt-4 font-semibold">
                        Reports are coming soon
                    </h2>
                    <p className="mt-2 max-w-md text-sm text-muted-foreground">
                        Reporting and Excel export will be added after the
                        transaction fields are confirmed.
                    </p>
                </div>
            </div>
        </>
    );
}

UserReports.layout = {
    breadcrumbs: [{ title: 'Reports', href: '/user/reports' }],
};
