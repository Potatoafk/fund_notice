import { Head } from '@inertiajs/react';
import { dashboard } from '@/routes';
import { index } from '@/routes/reports';

export default function ReportsIndex() {
    return (
        <>
            <Head title="Reports" />
            <div className="flex flex-col gap-6 p-4 md:p-8">
                <div>
                    <h1 className="text-3xl font-semibold tracking-tight">
                        Reports
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Reports are not available yet.
                    </p>
                </div>
            </div>
        </>
    );
}

ReportsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Reports', href: index() },
    ],
};
