import { ClipboardCheck } from 'lucide-react';
import AdminSectionPage from '@/components/admin-section-page';

export default function AdminProcessedTransactions() {
    return (
        <AdminSectionPage
            title="Processed transactions"
            description="Review transactions that have completed their allocation."
            heading="Processed transactions are ready"
            message="Completed allocation records and their management actions will be added here."
            icon={ClipboardCheck}
        />
    );
}

AdminProcessedTransactions.layout = {
    breadcrumbs: [
        {
            title: 'Processed transactions',
            href: '/admin/processed-transactions',
        },
    ],
};
