import { Link } from '@inertiajs/react';
import {
    BarChart3,
    BookMarked,
    Brain,
    GraduationCap,
    LayoutGrid,
    RotateCcw,
    Settings,
    Trophy,
} from 'lucide-react';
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
import { useRoute } from '@/hooks/use-route';
import type { NavItem } from '@/types';

export function AppSidebar() {
    const route = useRoute();

    const mainNavItems: NavItem[] = [
        {
            title: 'Dashboard',
            href: route('dashboard'),
            icon: LayoutGrid,
        },
        {
            title: 'Vocabulary',
            href: route('vocabulary.index'),
            icon: BookMarked,
        },
        {
            title: 'Practice',
            href: route('practice.index'),
            icon: Brain,
        },
        {
            title: 'Review',
            href: route('review.index'),
            icon: RotateCcw,
        },
        {
            title: 'Analytics',
            href: route('analytics.index'),
            icon: BarChart3,
        },
        {
            title: 'Achievements',
            href: route('achievements.index'),
            icon: Trophy,
        },
    ];

    const footerNavItems: NavItem[] = [
        {
            title: 'Learning',
            href: route('settings.learning.edit'),
            icon: GraduationCap,
        },
        {
            title: 'Settings',
            href: route('profile.edit'),
            icon: Settings,
        },
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={route('dashboard')} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}