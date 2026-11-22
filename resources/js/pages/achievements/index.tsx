import { Head } from '@inertiajs/react';
import { Lock, Trophy } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { Achievement } from '@/types';

type Props = {
    achievements: Achievement[];
    unlockedCount: number;
    totalCount: number;
};

export default function AchievementsIndex({
    achievements,
    unlockedCount,
    totalCount,
}: Props) {
    return (
        <>
            <Head title="Achievements" />
            <div className="flex flex-1 flex-col gap-6 p-4 md:p-6">
                <AchievementsHeader
                    unlockedCount={unlockedCount}
                    totalCount={totalCount}
                />

                <ul className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    {achievements.map((achievement) => (
                        <li key={achievement.id}>
                            <AchievementCard achievement={achievement} />
                        </li>
                    ))}
                </ul>
            </div>
        </>
    );
}

function AchievementsHeader({
    unlockedCount,
    totalCount,
}: {
    unlockedCount: number;
    totalCount: number;
}) {
    return (
        <div className="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 className="font-word text-2xl font-semibold">Achievements</h1>
                <p className="text-sm text-muted-foreground">
                    Milestones on your learning path.
                </p>
            </div>
            <Badge variant="secondary" className="gap-1 self-start">
                <Trophy className="size-3" />
                {unlockedCount}/{totalCount} unlocked
            </Badge>
        </div>
    );
}

function AchievementCard({ achievement }: { achievement: Achievement }) {
    return (
        <Card
            className={
                achievement.unlocked
                    ? 'border-amber-warm/40 bg-amber-warm/5'
                    : 'opacity-90'
            }
        >
            <CardHeader className="flex flex-row items-start justify-between space-y-0">
                <CardTitle className="text-base">{achievement.name}</CardTitle>
                {achievement.unlocked ? (
                    <Trophy className="size-4 text-amber-warm" />
                ) : (
                    <Lock className="size-4 text-muted-foreground" />
                )}
            </CardHeader>
            <CardContent className="space-y-3">
                <p className="text-sm text-muted-foreground">
                    {achievement.description}
                </p>
                <div className="space-y-1">
                    <div className="flex justify-between text-xs text-muted-foreground">
                        <span>
                            {achievement.current}/{achievement.threshold}
                        </span>
                        <span>{achievement.progress}%</span>
                    </div>
                    <div className="h-2 overflow-hidden rounded-full bg-muted">
                        <div
                            className="h-full bg-primary transition-all"
                            style={{ width: `${achievement.progress}%` }}
                        />
                    </div>
                </div>
            </CardContent>
        </Card>
    );
}

AchievementsIndex.layout = {
    breadcrumbs: [{ title: 'Achievements', href: '/achievements' }],
};