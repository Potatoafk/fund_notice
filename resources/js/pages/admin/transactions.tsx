import { FileText } from 'lucide-react';
import AdminSectionPage from '@/components/admin-section-page';

export default function AdminTransactions() {
    return (
        <AdminSectionPage
            title="Fund transactions"
            description="Review and manage fund transactions across the workspace."
            heading="Transaction management is ready"
            message="Transaction listing, creation, editing, and deletion will be added here."
            icon={FileText}
        />
    );
}

AdminTransactions.layout = {
    breadcrumbs: [{ title: 'Fund transactions', href: '/admin/transactions' }],
};
