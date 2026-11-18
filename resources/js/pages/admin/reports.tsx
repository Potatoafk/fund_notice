import { BarChart3 } from 'lucide-react';
import AdminSectionPage from '@/components/admin-section-page';

export default function AdminReports() {
    return (
        <AdminSectionPage
            title="Reports"
            description="Review administrative reports for fund activity."
            heading="Reports are ready"
            message="Administrative reporting and filtering will be added here."
            icon={BarChart3}
        />
    );
}

AdminReports.layout = {
    breadcrumbs: [{ title: 'Reports', href: '/admin/reports' }],
};
