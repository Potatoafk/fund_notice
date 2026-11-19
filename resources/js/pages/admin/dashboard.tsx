import { Form, Head } from '@inertiajs/react';
import { BarChart3, FileText, Users } from 'lucide-react';
import { dashboard } from '@/routes/admin';
import { store as storeUser } from '@/routes/admin/users';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { usePage } from '@inertiajs/react';

type ManagedUser = {
    id: number;
    name: string;
    email: string;
    created_at: string;
};

const metrics = [
    { label: 'Total notices', value: '128', icon: FileText },
    { label: 'Active users', value: '24', icon: Users },
    { label: 'Monthly activity', value: '86%', icon: BarChart3 },
];

export default function AdminDashboard() {
    const { users, flash } = usePage<{
        users: ManagedUser[];
        flash?: { status?: string };
    }>().props;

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

                <div className="grid gap-6 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
                    <div className="rounded-xl border border-border bg-card p-6">
                        <h2 className="font-semibold">Add a user account</h2>
                        <p className="mt-2 text-sm text-muted-foreground">
                            Create login credentials for a new user.
                        </p>
                        <Form
                            {...storeUser.form()}
                            resetOnSuccess={[
                                'name',
                                'email',
                                'password',
                                'password_confirmation',
                            ]}
                            className="mt-6 grid gap-4"
                        >
                            {({ errors, processing }) => (
                                <>
                                    <div className="grid gap-2">
                                        <Label htmlFor="user-name">Name</Label>
                                        <Input
                                            id="user-name"
                                            name="name"
                                            required
                                        />
                                        <InputError message={errors.name} />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="user-email">
                                            Email
                                        </Label>
                                        <Input
                                            id="user-email"
                                            name="email"
                                            type="email"
                                            required
                                        />
                                        <InputError message={errors.email} />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="user-password">
                                            Password
                                        </Label>
                                        <Input
                                            id="user-password"
                                            name="password"
                                            type="password"
                                            required
                                        />
                                        <InputError message={errors.password} />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="user-password-confirmation">
                                            Confirm password
                                        </Label>
                                        <Input
                                            id="user-password-confirmation"
                                            name="password_confirmation"
                                            type="password"
                                            required
                                        />
                                    </div>
                                    <Button type="submit" disabled={processing}>
                                        Create user
                                    </Button>
                                    {flash?.status && (
                                        <p className="text-sm text-green-600">
                                            {flash.status}
                                        </p>
                                    )}
                                </>
                            )}
                        </Form>
                    </div>

                    <div className="rounded-xl border border-border bg-card p-6">
                        <h2 className="font-semibold">User accounts</h2>
                        <div className="mt-4 divide-y divide-border">
                            {users.map((user) => (
                                <div
                                    key={user.id}
                                    className="flex items-center justify-between gap-4 py-3"
                                >
                                    <div>
                                        <p className="font-medium">
                                            {user.name}
                                        </p>
                                        <p className="text-sm text-muted-foreground">
                                            {user.email}
                                        </p>
                                    </div>
                                    <span className="text-xs text-muted-foreground">
                                        Active
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'Admin dashboard', href: dashboard() }],
};
