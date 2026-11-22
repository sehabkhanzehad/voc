import { Deferred, Head } from '@inertiajs/react';
import {
    Bar,
    BarChart,
    CartesianGrid,
    Cell,
    Pie,
    PieChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';
import { StatCard } from '@/components/vocabulary/stat-card';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import type { UserStats } from '@/types';

type CategoryRow = {
    id: number;
    name: string;
    color: string | null;
    words_count: number;
    mastered_count: number;
};

type ReviewVolumeRow = {
    date: string;
    reviews_completed: number;
    words_added: number;
    xp_earned: number;
};

type LearningDistribution = {
    new: number;
    learning: number;
    mastered: number;
};

type RecentReview = {
    id: number;
    rating: string;
    was_correct: boolean;
    reviewed_at: string;
    word: { id: number; word: string; meaning: string } | null;
};

type Props = {
    summary: UserStats;
    categoryBreakdown?: CategoryRow[];
    reviewVolume?: ReviewVolumeRow[];
    learningDistribution?: LearningDistribution;
    recentReviews?: RecentReview[];
};

const emptyDistribution: LearningDistribution = {
    new: 0,
    learning: 0,
    mastered: 0,
};

const PIE_COLORS = [
    'var(--color-chart-1)',
    'var(--color-chart-2)',
    'var(--color-chart-3)',
];

export default function AnalyticsIndex({
    summary,
    categoryBreakdown = [],
    reviewVolume = [],
    learningDistribution = emptyDistribution,
    recentReviews = [],
}: Props) {
    const stages = learningDistribution ?? emptyDistribution;

    return (
        <>
            <Head title="Analytics" />
            <div className="flex flex-1 flex-col gap-6 p-4 md:p-6">
                <div>
                    <h1 className="font-word text-2xl font-semibold">Analytics</h1>
                    <p className="text-sm text-muted-foreground">
                        Patterns in your study habits and deck growth.
                    </p>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <StatCard title="Total XP" value={summary.xp} />
                    <StatCard
                        title="Streak"
                        value={summary.streak_current}
                        hint={`Best ${summary.streak_best}`}
                        tone="amber"
                    />
                    <StatCard title="Mastered" value={summary.mastered_words} />
                    <StatCard
                        title="Leechs"
                        value={summary.leeches}
                        tone="sage"
                    />
                </div>

                <div className="grid gap-6 lg:grid-cols-2">
                    <Deferred
                        data="reviewVolume"
                        fallback={<ChartSkeleton title="30-day activity" />}
                    >
                        <Card>
                            <CardHeader>
                                <CardTitle className="text-base">
                                    30-day activity
                                </CardTitle>
                            </CardHeader>
                            <CardContent className="h-64">
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={reviewVolume}>
                                        <CartesianGrid
                                            strokeDasharray="3 3"
                                            vertical={false}
                                        />
                                        <XAxis
                                            dataKey="date"
                                            tick={{ fontSize: 10 }}
                                            tickFormatter={(value) =>
                                                new Date(value).toLocaleDateString(
                                                    undefined,
                                                    {
                                                        month: 'short',
                                                        day: 'numeric',
                                                    },
                                                )
                                            }
                                        />
                                        <YAxis tick={{ fontSize: 11 }} />
                                        <Tooltip />
                                        <Bar
                                            dataKey="reviews_completed"
                                            name="Reviews"
                                            fill="var(--color-chart-1)"
                                            radius={[3, 3, 0, 0]}
                                        />
                                    </BarChart>
                                </ResponsiveContainer>
                            </CardContent>
                        </Card>
                    </Deferred>

                    <Deferred
                        data="learningDistribution"
                        fallback={<ChartSkeleton title="Learning stages" />}
                    >
                        <LearningStagesChart distribution={stages} />
                    </Deferred>
                </div>

                <Deferred
                    data={['categoryBreakdown', 'recentReviews']}
                    fallback={<ListSkeleton />}
                >
                    <div className="grid gap-6 lg:grid-cols-2">
                        <Card>
                            <CardHeader>
                                <CardTitle className="text-base">
                                    By category
                                </CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-3">
                                {categoryBreakdown.map((row) => (
                                    <div
                                        key={row.id}
                                        className="flex items-center justify-between text-sm"
                                    >
                                        <span>{row.name}</span>
                                        <span className="text-muted-foreground">
                                            {row.mastered_count}/{row.words_count}{' '}
                                            mastered
                                        </span>
                                    </div>
                                ))}
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader>
                                <CardTitle className="text-base">
                                    Recent reviews
                                </CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-3">
                                {recentReviews.map((review) => (
                                    <div
                                        key={review.id}
                                        className="flex items-center justify-between gap-2 text-sm"
                                    >
                                        <span className="font-word font-medium">
                                            {review.word?.word ?? '—'}
                                        </span>
                                        <span
                                            className={
                                                review.was_correct
                                                    ? 'text-primary'
                                                    : 'text-destructive'
                                            }
                                        >
                                            {review.rating}
                                        </span>
                                    </div>
                                ))}
                            </CardContent>
                        </Card>
                    </div>
                </Deferred>
            </div>
        </>
    );
}

function LearningStagesChart({
    distribution,
}: {
    distribution: LearningDistribution;
}) {
  const pieData = [
    { name: 'New', value: distribution.new },
    { name: 'Learning', value: distribution.learning },
    { name: 'Mastered', value: distribution.mastered },
  ];

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Learning stages</CardTitle>
      </CardHeader>
      <CardContent className="flex h-64 items-center justify-center">
        <ResponsiveContainer width="100%" height="100%">
          <PieChart>
            <Pie
              data={pieData}
              dataKey="value"
              nameKey="name"
              innerRadius={50}
              outerRadius={80}
            >
              {PIE_COLORS.map((color, index) => (
                <Cell key={index} fill={color} />
              ))}
            </Pie>
            <Tooltip />
          </PieChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  );
}

function ChartSkeleton({ title }: { title: string }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle className="text-base">{title}</CardTitle>
            </CardHeader>
            <CardContent>
                <Skeleton className="h-64 w-full" />
            </CardContent>
        </Card>
    );
}

function ListSkeleton() {
    return (
        <div className="grid gap-6 lg:grid-cols-2">
            <Skeleton className="h-48 w-full rounded-xl" />
            <Skeleton className="h-48 w-full rounded-xl" />
        </div>
    );
}

AnalyticsIndex.layout = {
    breadcrumbs: [{ title: 'Analytics', href: '/analytics' }],
};