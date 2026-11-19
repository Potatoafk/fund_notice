import { Head, Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

type Props = {
    releaseName: string;
    type: string;
};

export default function LgsfSharedType({ releaseName, type }: Props) {
    return (
        <>
            <Head title={`${releaseName} ${type}`} />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <Link
                    href="/releases/lgsf/types"
                    className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                >
                    <ArrowLeft className="size-4" aria-hidden="true" />
                    Back to LGSF types
                </Link>

                <section className="rounded-xl border border-border bg-card p-6">
                    <p className="text-sm font-medium text-primary">
                        {releaseName}
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold">{type}</h1>
                    <p className="mt-3 text-muted-foreground">
                        This page uses the shared LGSF release form.
                    </p>
                </section>
            </div>
        </>
    );
}

LgsfSharedType.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'LGSF types', href: '/releases/lgsf/types' },
    ],
};
