import { Head } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';

type AdminSectionPageProps = {
    title: string;
    description: string;
    heading: string;
    message: string;
    icon: LucideIcon;
};

export default function AdminSectionPage({
    title,
    description,
    heading,
    message,
    icon: Icon,
}: AdminSectionPageProps) {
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
                    <p className="mt-2 text-muted-foreground">{description}</p>
                </div>

                <div className="flex min-h-64 flex-col items-center justify-center rounded-xl border border-dashed border-border bg-card p-6 text-center">
                    <Icon
                        className="size-8 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <h2 className="mt-4 font-semibold">{heading}</h2>
                    <p className="mt-2 max-w-md text-sm text-muted-foreground">
                        {message}
                    </p>
                </div>
            </div>
        </>
    );
}
