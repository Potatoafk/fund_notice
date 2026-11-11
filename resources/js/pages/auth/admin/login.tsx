import { Form, Head } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { home, login } from '@/routes';
import { store } from '@/routes/admin/login';

export default function AdminLogin() {
    return (
        <>
            <Head title="Admin sign in" />

            <div className="mb-2 flex items-center justify-center gap-2 text-sm font-medium text-primary">
                <ShieldCheck className="size-4" aria-hidden="true" />
                Secure administrator access
            </div>

            <Form
                {...store.form()}
                resetOnSuccess={['password']}
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <div className="grid gap-6">
                        <input type="hidden" name="login_as" value="admin" />

                        <div className="grid gap-2">
                            <Label htmlFor="email">Admin email address</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                required
                                autoFocus
                                autoComplete="email"
                                placeholder="admin@example.com"
                            />
                            <InputError message={errors.email} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="password">Password</Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoComplete="current-password"
                                placeholder="Password"
                            />
                            <InputError message={errors.password} />
                        </div>

                        <Button
                            type="submit"
                            className="w-full"
                            disabled={processing}
                        >
                            {processing && <Spinner />}
                            Sign in as admin
                        </Button>

                        <p className="text-center text-sm text-muted-foreground">
                            Not an administrator?{' '}
                            <TextLink href={login()}>
                                Sign in as a user
                            </TextLink>
                        </p>
                    </div>
                )}
            </Form>

            <TextLink href={home()} className="mx-auto text-sm">
                Return to home
            </TextLink>
        </>
    );
}

AdminLogin.layout = {
    title: 'Admin portal',
    description: 'Sign in to manage Fund Notice.',
};
