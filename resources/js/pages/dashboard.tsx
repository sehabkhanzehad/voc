import { Head, Link } from '@inertiajs/react';
import { Flame, Library, Sparkles, Target, TrendingUp, Zap } from 'lucide-react';
import {
    Bar,
    BarChart,
    CartesianGrid,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';
import { StatCard } from '@/components/vocabulary/stat-card';
import { StudyFlowStepper } from '@/components/vocabulary/study-flow-stepper';
import { ProgressRing } from '@/components/vocabulary/progress-ring';
import { WordOfTheDayCard } from '@/components/vocabulary/word-of-the-day-card';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useRoute } from '@/hooks/use-route';
import type { StudySessionState, UserStats, WordSummary } from '@/types';

type Props = {
    stats: UserStats;
    wordOfTheDay: WordSummary | null;
    dueReviewsCount: number;
    studySession: StudySessionState;
};

export default function Dashboard({
    stats,
    wordOfTheDay,
    dueReviewsCount,
    studySession,
}: Props) {
    const route = useRoute();

    const activityChart = stats.recent_activity.map((row) => ({
        ...row,
        label: new Date(row.date).toLocaleDateString(undefined, {
            weekday: 'short',
        }),
    }));

    const statusChart = [
        { name: 'New', count: stats.new_words },
        { name: 'Learning', count: stats.learning_words },
        { name: 'Mastered', count: stats.mastered_words },
    ];

    return (
        <>
            <Head title="Dashboard" />

            <div className="flex flex-1 flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 className="font-word text-2xl font-semibold tracking-tight">
                            Good to see you
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            {stats.goal_met_today
                                ? 'Daily goal met — nice work.'
                                : 'A short session keeps your streak alive.'}
                        </p>
                    </div>
                    <Button asChild className="gap-2">
                        <Link href={route('study.today')}>
                            <Sparkles className="size-4" />
                            Start my day
                        </Link>
                    </Button>
                </div>

                <MotionStats stats={stats} dueReviewsCount={dueReviewsCount} />

                <div className="grid gap-6 lg:grid-cols-3">
                    <WordOfTheDayCard word={wordOfTheDay} className="lg:col-span-1" />

                    <Card className="lg:col-span-2">
                        <CardHeader>
                            <CardTitle className="text-base">Today&apos;s flow</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <StudyFlowStepper
                                steps={studySession.steps}
                                currentStep={studySession.current_step}
                                completed={studySession.steps_completed}
                            />
                            <div className="flex flex-wrap gap-2">
                                <Button asChild size="sm" variant="secondary">
                                    <Link href={route('review.session')}>
                                        Reviews ({dueReviewsCount})
                                    </Link>
                                </Button>
                                <Button asChild size="sm" variant="secondary">
                                    <Link href={route('practice.index')}>
                                        Practice
                                    </Link>
                                </Button>
                                <Button asChild size="sm" variant="outline">
                                    <Link href={route('vocabulary.create')}>
                                        Add words
                                    </Link>
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <div className="grid gap-6 lg:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">Last 7 days</CardTitle>
                        </CardHeader>
                        <CardContent className="h-64">
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={activityChart}>
                                    <CartesianGrid strokeDasharray="3 3" vertical={false} />
                                    <XAxis dataKey="label" tick={{ fontSize: 12 }} />
                                    <YAxis tick={{ fontSize: 12 }} />
                                    <Tooltip />
                                    <Bar
                                        dataKey="reviews_completed"
                                        name="Reviews"
                                        fill="var(--color-chart-1)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                    <Bar
                                        dataKey="xp_earned"
                                        name="XP"
                                        fill="var(--color-chart-2)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">Deck makeup</CardTitle>
                        </CardHeader>
                        <CardContent className="h-64">
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={statusChart} layout="vertical">
                                    <CartesianGrid strokeDasharray="3 3" horizontal={false} />
                                    <XAxis type="number" tick={{ fontSize: 12 }} />
                                    <YAxis
                                        type="category"
                                        dataKey="name"
                                        width={80}
                                        tick={{ fontSize: 12 }}
                                    />
                                    <Tooltip />
                                    <Bar
                                        dataKey="count"
                                        fill="var(--color-chart-3)"
                                        radius={[0, 4, 4, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

function MotionStats({
    stats,
    dueReviewsCount,
}: {
    stats: UserStats;
    dueReviewsCount: number;
}) {
    return (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
                title="Streak"
                value={stats.streak_current}
                hint={`Best: ${stats.streak_best} days`}
                icon={Flame}
                tone="amber"
            />
            <StatCard
                title="Due reviews"
                value={dueReviewsCount}
                hint={`${stats.reviews_today} done today`}
                icon={Target}
                tone="sage"
            />
            <StatCard
                title="Words in deck"
                value={stats.total_words}
                hint={`${stats.mastered_words} mastered`}
                icon={Library}
            />
            <Card className="flex flex-row items-center gap-4 p-4 shadow-sm">
                <ProgressRing
                    value={stats.reviews_today}
                    max={stats.daily_review_goal}
                    label="Review goal"
                />
                <div className="space-y-1">
                    <p className="text-sm font-medium text-muted-foreground">
                        Review goal
                    </p>
                    <p className="flex items-center gap-1 text-sm">
                        <Zap className="size-4 text-amber-warm" />
                        {stats.xp_today} XP today
                    </p>
                    <p className="flex items-center gap-1 text-xs text-muted-foreground">
                        <TrendingUp className="size-3" />
                        {stats.xp} total XP
                    </p>
                </div>
            </Card>
        </div>
    );
}

Dashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }],
};