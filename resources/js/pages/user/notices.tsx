import { Head } from '@inertiajs/react';
import { Bell } from 'lucide-react';

export default function UserNotices() {
    return (
        <>
            <Head title="Generated notices" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Workspace
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Generated notices
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Review and download notices generated from saved
                        transactions.
                    </p>
                </div>
                <div className="flex min-h-64 flex-col items-center justify-center rounded-xl border border-dashed border-border bg-card p-6 text-center">
                    <Bell
                        className="size-8 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <h2 className="mt-4 font-semibold">No notices generated</h2>
                    <p className="mt-2 max-w-md text-sm text-muted-foreground">
                        Generated notices will appear here after a transaction
                        is completed.
                    </p>
                </div>
            </div>
        </>
    );
}

UserNotices.layout = {
    breadcrumbs: [{ title: 'Generated notices', href: '/user/notices' }],
};
