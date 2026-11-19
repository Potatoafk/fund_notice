import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, ArrowUpRight } from 'lucide-react';
import { dashboard } from '@/routes';

type ReleaseType = {
    id: number;
    name: string;
};

type Props = {
    release: {
        id: number;
        name: string;
    };
    types: ReleaseType[];
};

const sharedTypes = new Set(['FA', 'GGGP', 'SAFPB', 'SBDB', 'NDRRF']);

export default function LgsfTypes({ release, types }: Props) {
    return (
        <>
            <Head title={`${release.name} release types`} />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div>
                    <Link
                        href={dashboard()}
                        className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        Back to dashboard
                    </Link>
                    <p className="mt-6 text-sm font-medium text-primary">
                        Release
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold">
                        {release.name} types
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Select the type you want to open.
                    </p>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {types.map((type) => {
                        const typeSlug = type.name.toLowerCase();
                        const flow = sharedTypes.has(type.name)
                            ? 'shared'
                            : 'special';

                        return (
                            <Link
                                key={type.id}
                                href={`/releases/lgsf/types/${flow}/${typeSlug}`}
                                className="group rounded-xl border border-border bg-card p-5 transition-colors hover:border-primary/50 hover:bg-muted/40"
                            >
                                <div className="flex items-center justify-between">
                                    <h2 className="text-lg font-semibold">
                                        {type.name}
                                    </h2>
                                    <ArrowUpRight
                                        className="size-5 text-muted-foreground transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                                        aria-hidden="true"
                                    />
                                </div>
                            </Link>
                        );
                    })}
                </div>
            </div>
        </>
    );
}

LgsfTypes.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'LGSF types', href: '/releases/lgsf/types' },
    ],
};
