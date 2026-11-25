import { Head, Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import ReceivingTransactionForm, {
    type ReceivingTransactionFormProps,
} from '@/components/receiving-transaction-form';
import { dashboard } from '@/routes';

type PlaceholderProps = {
    release: {
        id: number;
        name: string;
    };
    releaseName?: never;
};

type Props =
    | PlaceholderProps
    | Omit<ReceivingTransactionFormProps, 'backHref' | 'backLabel'>;

export default function ReleaseShow(props: Props) {
    if (props.releaseName !== undefined) {
        return (
            <ReceivingTransactionForm
                {...props}
                backHref={dashboard.url()}
                backLabel="Back to dashboard"
            />
        );
    }

    const { release } = props;
    return (
        <>
            <Head title={`${release.name} release`} />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <Link
                    href={dashboard()}
                    className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                >
                    <ArrowLeft className="size-4" aria-hidden="true" />
                    Back to dashboard
                </Link>

                <section className="rounded-xl border border-border bg-card p-6">
                    <p className="text-sm font-medium text-primary">
                        Release
                    </p>
                    <h1 className="mt-1 text-3xl font-semibold">
                        {release.name}
                    </h1>
                    <p className="mt-3 text-muted-foreground">
                        Release details will appear here.
                    </p>
                </section>
            </div>
        </>
    );
}

ReleaseShow.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
    ],
};
