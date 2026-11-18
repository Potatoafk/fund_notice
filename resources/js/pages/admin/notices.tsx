import { Bell } from 'lucide-react';
import AdminSectionPage from '@/components/admin-section-page';

export default function AdminNotices() {
    return (
        <AdminSectionPage
            title="Generated notices"
            description="Review and manage notices generated from fund transactions."
            heading="Notice management is ready"
            message="Generated notice listing, review, and deletion will be added here."
            icon={Bell}
        />
    );
}

AdminNotices.layout = {
    breadcrumbs: [{ title: 'Generated notices', href: '/admin/notices' }],
};
