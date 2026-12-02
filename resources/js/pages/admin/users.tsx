import { Form, Head, Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { destroy, index, store, update } from '@/routes/admin/users';

type ManagedUser = {
    id: number;
    name: string;
    email: string;
};

type Props = {
    users: {
        data: ManagedUser[];
        current_page: number;
        last_page: number;
        total: number;
    };
};

export default function AdminUsers({ users }: Props) {
    const [formOpen, setFormOpen] = useState(false);
    const [editingUser, setEditingUser] = useState<ManagedUser | null>(null);
    const [deleteTarget, setDeleteTarget] = useState<ManagedUser | null>(null);

    return (
        <>
            <Head title="User accounts" />
            <div className="flex flex-col gap-6 p-4 md:p-8">
                <div className="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p className="text-sm font-medium text-primary">
                            Administration
                        </p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                            User accounts
                        </h1>
                        <p className="mt-2 text-sm text-muted-foreground">
                            Manage employee login accounts. {users.total} total.
                        </p>
                    </div>
                    <Button
                        onClick={() => {
                            setEditingUser(null);
                            setFormOpen(true);
                        }}
                    >
                        <Plus /> Add user
                    </Button>
                </div>

                <div className="overflow-hidden rounded-xl border border-border bg-card">
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b bg-muted/40">
                                    <th className="px-4 py-3 text-left font-medium">
                                        Name
                                    </th>
                                    <th className="px-4 py-3 text-left font-medium">
                                        Email
                                    </th>
                                    <th className="px-4 py-3 text-right font-medium">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {users.data.length === 0 ? (
                                    <tr>
                                        <td
                                            colSpan={3}
                                            className="px-4 py-6 text-center text-muted-foreground"
                                        >
                                            No user accounts found.
                                        </td>
                                    </tr>
                                ) : (
                                    users.data.map((user) => (
                                        <tr
                                            key={user.id}
                                            className="border-b last:border-0"
                                        >
                                            <td className="px-4 py-3 font-medium">
                                                {user.name}
                                            </td>
                                            <td className="px-4 py-3">
                                                {user.email}
                                            </td>
                                            <td className="px-4 py-3 text-right whitespace-nowrap">
                                                <Button
                                                    variant="ghost"
                                                    size="sm"
                                                    aria-label={`Edit ${user.name}`}
                                                    onClick={() => {
                                                        setEditingUser(user);
                                                        setFormOpen(true);
                                                    }}
                                                >
                                                    Edit
                                                </Button>
                                                <Button
                                                    variant="ghost"
                                                    size="sm"
                                                    className="text-destructive"
                                                    aria-label={`Delete ${user.name}`}
                                                    onClick={() =>
                                                        setDeleteTarget(user)
                                                    }
                                                >
                                                    Delete
                                                </Button>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {users.last_page > 1 && (
                    <nav
                        className="flex items-center justify-between gap-4"
                        aria-label="User account pages"
                    >
                        <p className="text-sm text-muted-foreground">
                            Page {users.current_page} of {users.last_page}
                        </p>
                        <div className="flex gap-2">
                            {users.current_page > 1 && (
                                <Button variant="outline" size="sm" asChild>
                                    <Link
                                        href={index({
                                            query: {
                                                page: users.current_page - 1,
                                            },
                                        })}
                                    >
                                        Previous
                                    </Link>
                                </Button>
                            )}
                            {users.current_page < users.last_page && (
                                <Button variant="outline" size="sm" asChild>
                                    <Link
                                        href={index({
                                            query: {
                                                page: users.current_page + 1,
                                            },
                                        })}
                                    >
                                        Next
                                    </Link>
                                </Button>
                            )}
                        </div>
                    </nav>
                )}
            </div>

            <Dialog open={formOpen} onOpenChange={setFormOpen}>
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>
                            {editingUser
                                ? 'Edit user account'
                                : 'Add user account'}
                        </DialogTitle>
                        <DialogDescription>
                            {editingUser
                                ? 'Update the account details. Leave the password blank to keep it unchanged.'
                                : 'Create login credentials for an employee.'}
                        </DialogDescription>
                    </DialogHeader>
                    <Form
                        {...(editingUser
                            ? update.form(editingUser.id)
                            : store.form())}
                        onSuccess={() => setFormOpen(false)}
                        className="grid gap-4"
                    >
                        {({ errors, processing }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="account-name">Name</Label>
                                    <Input
                                        id="account-name"
                                        name="name"
                                        defaultValue={editingUser?.name}
                                        required
                                        autoComplete="name"
                                    />
                                    <InputError message={errors.name} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="account-email">Email</Label>
                                    <Input
                                        id="account-email"
                                        name="email"
                                        type="email"
                                        defaultValue={editingUser?.email}
                                        required
                                        autoComplete="email"
                                    />
                                    <InputError message={errors.email} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="account-password">
                                        {editingUser
                                            ? 'New password (optional)'
                                            : 'Password'}
                                    </Label>
                                    <Input
                                        id="account-password"
                                        name="password"
                                        type="password"
                                        required={!editingUser}
                                        autoComplete="new-password"
                                    />
                                    <InputError message={errors.password} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="account-password-confirmation">
                                        Confirm password
                                    </Label>
                                    <Input
                                        id="account-password-confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        required={!editingUser}
                                        autoComplete="new-password"
                                    />
                                </div>
                                <DialogFooter>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() => setFormOpen(false)}
                                        disabled={processing}
                                    >
                                        Cancel
                                    </Button>
                                    <Button type="submit" disabled={processing}>
                                        {processing
                                            ? 'Saving...'
                                            : editingUser
                                              ? 'Save changes'
                                              : 'Create user'}
                                    </Button>
                                </DialogFooter>
                            </>
                        )}
                    </Form>
                </DialogContent>
            </Dialog>

            <Dialog
                open={deleteTarget !== null}
                onOpenChange={(open) => !open && setDeleteTarget(null)}
            >
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Delete user account</DialogTitle>
                        <DialogDescription>
                            Delete {deleteTarget?.name} ({deleteTarget?.email})?
                            This permanently removes their account and passkeys
                            and cannot be undone.
                        </DialogDescription>
                    </DialogHeader>
                    {deleteTarget && (
                        <Form
                            {...destroy.form(deleteTarget.id)}
                            onSuccess={() => setDeleteTarget(null)}
                        >
                            {({ processing }) => (
                                <DialogFooter>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() => setDeleteTarget(null)}
                                        disabled={processing}
                                    >
                                        Cancel
                                    </Button>
                                    <Button
                                        type="submit"
                                        variant="destructive"
                                        disabled={processing}
                                    >
                                        {processing
                                            ? 'Deleting...'
                                            : 'Delete account'}
                                    </Button>
                                </DialogFooter>
                            )}
                        </Form>
                    )}
                </DialogContent>
            </Dialog>
        </>
    );
}

AdminUsers.layout = {
    breadcrumbs: [{ title: 'User accounts', href: index() }],
};
