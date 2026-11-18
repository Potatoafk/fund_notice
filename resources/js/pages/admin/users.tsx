import { Users } from 'lucide-react';
import AdminSectionPage from '@/components/admin-section-page';

export default function AdminUsers() {
    return (
        <AdminSectionPage
            title="User accounts"
            description="Manage the user accounts that access Fund Notice."
            heading="User management is ready"
            message="User listing, creation, editing, and deletion will be added here."
            icon={Users}
        />
    );
}

AdminUsers.layout = {
    breadcrumbs: [{ title: 'User accounts', href: '/admin/users' }],
};
