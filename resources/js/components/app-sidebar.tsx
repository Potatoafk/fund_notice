import { Link, usePage } from '@inertiajs/react';
import {
    BookOpen,
    ChartNoAxesCombined,
    FileText,
    FolderGit2,
    FolderOpen,
    Layers,
    LayoutGrid,
    ReceiptText,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { useCurrentUrl } from '@/hooks/use-current-url';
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
import { index as allocatedReleasesIndex } from '@/routes/allocated-releases';
import { index as transactionsIndex } from '@/routes/receiving-transactions';
import { show as releaseShow } from '@/routes/releases';
import { types as lgsfTypes } from '@/routes/releases/lgsf';
import { index as reportsIndex } from '@/routes/reports';
import { dashboard as userDashboard } from '@/routes/user';
import type { NavItem } from '@/types';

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
    const { isCurrentUrl } = useCurrentUrl();
    const isAdmin = auth.guard === 'admin';
    const dashboardHref = isAdmin ? adminDashboard() : dashboard();

    const mainNavItems: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboardHref,
            icon: LayoutGrid,
            isActive: !isAdmin && isCurrentUrl(userDashboard()),
        },
        ...(!isAdmin
            ? [
                  {
                      title: 'Fund Transactions',
                      href: transactionsIndex(),
                      icon: ReceiptText,
                  },
                  {
                      title: 'Allocated Releases',
                      href: allocatedReleasesIndex(),
                      icon: FolderOpen,
                  },
                  {
                      title: 'Reports',
                      href: reportsIndex(),
                      icon: ChartNoAxesCombined,
                  },
              ]
            : []),
    ];
    const releaseNavItems: NavItem[] = [
        {
            title: 'LGSF',
            href: lgsfTypes(),
            icon: Layers,
        },
        ...['NTA', 'PGF', 'SSNT'].map((name) => ({
            title: name,
            href: releaseShow(name.toLowerCase()),
            icon: FileText,
        })),
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboardHref} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
                {!isAdmin && (
                    <NavMain label="Releases" items={releaseNavItems} />
                )}
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
