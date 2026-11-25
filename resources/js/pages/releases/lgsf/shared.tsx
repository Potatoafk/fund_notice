import ReceivingTransactionForm, {
    type ReceivingTransactionFormProps,
} from '@/components/receiving-transaction-form';
import { dashboard } from '@/routes';
import { types } from '@/routes/releases/lgsf';

type Props = Omit<ReceivingTransactionFormProps, 'backHref' | 'backLabel'>;

export default function LgsfSharedType(props: Props) {
    return (
        <ReceivingTransactionForm
            {...props}
            backHref={types.url()}
            backLabel="Back to LGSF types"
        />
    );
}

LgsfSharedType.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'LGSF types', href: types() },
    ],
};
