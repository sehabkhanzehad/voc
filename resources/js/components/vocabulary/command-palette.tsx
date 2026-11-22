import { router } from '@inertiajs/react';
import {
    BarChart3,
    BookMarked,
    Brain,
    GraduationCap,
    LayoutDashboard,
    RotateCcw,
    Settings,
    Sparkles,
    Trophy,
} from 'lucide-react';
import { useCallback, useEffect, useState } from 'react';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { useRoute } from '@/hooks/use-route';
import { cn } from '@/lib/utils';

type CommandItem = {
    id: string;
    label: string;
    keywords: string;
    href: string;
    icon: React.ComponentType<{ className?: string }>;
};

export function CommandPalette() {
    const route = useRoute();
    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState('');

    const items: CommandItem[] = [
        {
            id: 'dashboard',
            label: 'Dashboard',
            keywords: 'home stats',
            href: route('dashboard'),
            icon: LayoutDashboard,
        },
        {
            id: 'vocabulary',
            label: 'Vocabulary',
            keywords: 'words list',
            href: route('vocabulary.index'),
            icon: BookMarked,
        },
        {
            id: 'practice',
            label: 'Practice',
            keywords: 'quiz',
            href: route('practice.index'),
            icon: Brain,
        },
        {
            id: 'review',
            label: 'Review',
            keywords: 'srs flashcards',
            href: route('review.index'),
            icon: RotateCcw,
        },
        {
            id: 'analytics',
            label: 'Analytics',
            keywords: 'charts progress',
            href: route('analytics.index'),
            icon: BarChart3,
        },
        {
            id: 'achievements',
            label: 'Achievements',
            keywords: 'badges xp',
            href: route('achievements.index'),
            icon: Trophy,
        },
        {
            id: 'study',
            label: 'Start my day',
            keywords: 'flow today',
            href: route('study.today'),
            icon: Sparkles,
        },
        {
            id: 'learning',
            label: 'Learning settings',
            keywords: 'goals srs',
            href: route('settings.learning.edit'),
            icon: GraduationCap,
        },
        {
            id: 'profile',
            label: 'Profile settings',
            keywords: 'account',
            href: route('profile.edit'),
            icon: Settings,
        },
    ];

    const filtered = items.filter((item) => {
        const haystack = `${item.label} ${item.keywords}`.toLowerCase();
        return haystack.includes(query.trim().toLowerCase());
    });

    const go = useCallback((href: string) => {
        setOpen(false);
        setQuery('');
        router.visit(href);
    }, []);

    useEffect(() => {
        const onKeyDown = (event: KeyboardEvent) => {
            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                setOpen((value) => ! value);
            }
        };

        window.addEventListener('keydown', onKeyDown);
        return () => window.removeEventListener('keydown', onKeyDown);
    }, []);

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogContent className="gap-0 overflow-hidden p-0 sm:max-w-lg">
                <DialogHeader className="border-b px-4 py-3">
                    <DialogTitle className="text-base">Quick jump</DialogTitle>
                    <DialogDescription className="sr-only">
                        Search pages and study areas. Press Ctrl+K or ⌘K to open.
                    </DialogDescription>
                </DialogHeader>
                <div className="border-b px-4 py-2">
                    <Input
                        value={query}
                        onChange={(event) => setQuery(event.target.value)}
                        placeholder="Where to next?"
                        autoFocus
                        className="border-0 shadow-none focus-visible:ring-0"
                    />
                </div>
                <ul className="max-h-72 overflow-y-auto p-2">
                    {filtered.length === 0 ? (
                        <li className="px-3 py-6 text-center text-sm text-muted-foreground">
                            No matches — try &quot;review&quot; or &quot;vocabulary&quot;.
                        </li>
                    ) : (
                        filtered.map((item) => (
                            <li key={item.id}>
                                <button
                                    type="button"
                                    onClick={() => go(item.href)}
                                    className={cn(
                                        'flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm',
                                        'hover:bg-accent hover:text-accent-foreground',
                                    )}
                                >
                                    <item.icon className="size-4 shrink-0 opacity-70" />
                                    <span>{item.label}</span>
                                </button>
                            </li>
                        ))
                    )}
                </ul>
            </DialogContent>
        </Dialog>
    );
}