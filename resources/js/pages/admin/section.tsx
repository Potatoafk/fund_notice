import { Head } from '@inertiajs/react';

type Props = {
    title: string;
    description: string;
};

export default function AdminSection({ title, description }: Props) {
    return (
        <>
            <Head title={title} />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <p className="text-sm font-medium text-primary">
                        Administration
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                        {title}
                    </h1>
                </div>
                <div className="rounded-xl border border-border bg-card p-6">
                    <p className="text-sm text-muted-foreground">
                        {description}
                    </p>
                </div>
            </div>
        </>
    );
}
