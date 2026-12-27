import { Link, usePage } from '@inertiajs/react';
import {
    BookOpen,
    ChartNoAxesCombined,
    FileText,
    FolderGit2,
    FolderOpen,
    Landmark,
    Layers,
    LayoutGrid,
    MapPin,
    Printer,
    ReceiptText,
    Users,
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
import { index as adminBanksIndex } from '@/routes/admin/banks';
import { index as adminFundNumbersIndex } from '@/routes/admin/fund-numbers';
import { index as adminLocationsIndex } from '@/routes/admin/locations';
import { index as adminReleasesIndex } from '@/routes/admin/releases';
import { index as adminUsersIndex } from '@/routes/admin/users';
import { index as allocatedReleasesIndex } from '@/routes/allocated-releases';
import { index as nadaiIndex } from '@/routes/nadai';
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
                  {
                      title: 'Print NADAI',
                      href: nadaiIndex(),
                      icon: Printer,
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
    const adminNavItems: NavItem[] = [
        {
            title: 'User accounts',
            href: adminUsersIndex(),
            icon: Users,
        },
        {
            title: 'Fund numbers',
            href: adminFundNumbersIndex(),
            icon: ReceiptText,
        },
        {
            title: 'Releases and types',
            href: adminReleasesIndex(),
            icon: Layers,
        },
        {
            title: 'Locations',
            href: adminLocationsIndex(),
            icon: MapPin,
        },
        {
            title: 'Banks and branches',
            href: adminBanksIndex(),
            icon: Landmark,
        },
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
                {isAdmin && (
                    <NavMain label="Administration" items={adminNavItems} />
                )}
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
