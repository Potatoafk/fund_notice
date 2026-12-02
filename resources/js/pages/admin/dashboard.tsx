import { Head } from '@inertiajs/react';
import { BarChart3, FileText, Users } from 'lucide-react';
import { dashboard } from '@/routes/admin';

const metrics = [
    { label: 'Total notices', value: '128', icon: FileText },
    { label: 'Active users', value: '24', icon: Users },
    { label: 'Monthly activity', value: '86%', icon: BarChart3 },
];

export default function AdminDashboard() {
    return (
        <>
            <Head title="Admin dashboard" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Administration
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        Good morning, Admin
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Keep your fund notices and team workspace running
                        smoothly.
                    </p>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    {metrics.map(({ label, value, icon: Icon }) => (
                        <div
                            key={label}
                            className="rounded-xl border border-border bg-card p-5"
                        >
                            <Icon
                                className="size-5 text-primary"
                                aria-hidden="true"
                            />
                            <p className="mt-6 text-sm text-muted-foreground">
                                {label}
                            </p>
                            <p className="mt-1 text-3xl font-semibold">
                                {value}
                            </p>
                        </div>
                    ))}
                </div>

                <div className="rounded-xl border border-border bg-card p-6">
                    <h2 className="font-semibold">Admin workspace</h2>
                    <p className="mt-2 text-sm text-muted-foreground">
                        Use the navigation to manage notices, users, and account
                        settings.
                    </p>
                </div>
            </div>
        </>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'Admin dashboard', href: dashboard() }],
};
