import type { LucideIcon } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { cn } from '@/lib/utils';

type Props = {
    title: string;
    value: string | number;
    hint?: string;
    icon?: LucideIcon;
    className?: string;
    tone?: 'default' | 'sage' | 'amber';
};

export function StatCard({
    title,
    value,
    hint,
    icon: Icon,
    className,
    tone = 'default',
}: Props) {
    const toneClass = {
        default: 'border-border/80',
        sage: 'border-sage/30 bg-sage/5',
        amber: 'border-amber-warm/40 bg-amber-warm/10',
    }[tone];

    return (
        <Card className={cn('shadow-sm', toneClass, className)}>
            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle className="text-sm font-medium text-muted-foreground">
                    {title}
                </CardTitle>
                {Icon ? (
                    <Icon className="size-4 text-muted-foreground" aria-hidden />
                ) : null}
            </CardHeader>
            <CardContent>
                <p className="font-word text-2xl font-semibold tracking-tight">
                    {value}
                </p>
                {hint ? (
                    <p className="mt-1 text-xs text-muted-foreground">{hint}</p>
                ) : null}
            </CardContent>
        </Card>
    );
}