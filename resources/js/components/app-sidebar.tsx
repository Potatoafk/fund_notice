import { Link } from '@inertiajs/react';
import {
    BarChart3,
    Bell,
    BookOpen,
    ClipboardCheck,
    FileText,
    FolderGit2,
    LayoutGrid,
    Users,
} from 'lucide-react';
import { usePage } from '@inertiajs/react';
import AppLogo from '@/components/app-logo';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { dashboard as adminDashboard } from '@/routes/admin';
import type { NavItem } from '@/types';

const userNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Fund Transactions',
        href: '/user/transactions',
        icon: FileText,
    },
    {
        title: 'Processed Transactions',
        href: '/user/processed-transactions',
        icon: ClipboardCheck,
    },
    {
        title: 'Generated Notices',
        href: '/user/notices',
        icon: Bell,
    },
    {
        title: 'Reports',
        href: '/user/reports',
        icon: BarChart3,
    },
];

const adminNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: adminDashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'User Accounts',
        href: '/admin/users',
        icon: Users,
    },
    {
        title: 'Fund Transactions',
        href: '/admin/transactions',
        icon: FileText,
    },
    {
        title: 'Processed Transactions',
        href: '/admin/processed-transactions',
        icon: ClipboardCheck,
    },
    {
        title: 'Generated Notices',
        href: '/admin/notices',
        icon: Bell,
    },
    {
        title: 'Reports',
        href: '/admin/reports',
        icon: BarChart3,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/react-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#react',
        icon: BookOpen,
    },
];

export function AppSidebar() {
    const { auth } = usePage().props;
    const isAdmin = auth.guard === 'admin';
    const navItems = isAdmin ? adminNavItems : userNavItems;

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link
                                href={isAdmin ? adminDashboard() : dashboard()}
                                prefetch
                            >
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain
                    items={navItems}
                    label={isAdmin ? 'Administration' : 'Workspace'}
                />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
