import { Head, Link } from '@inertiajs/react';
import { RotateCcw } from 'lucide-react';
import { ProgressRing } from '@/components/vocabulary/progress-ring';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useRoute } from '@/hooks/use-route';
import type { ReviewDirection } from '@/types';

type Props = {
    dueCount: number;
    dailyReviewGoal: number;
    reviewDirection: ReviewDirection;
};

export default function ReviewIndex({
    dueCount,
    dailyReviewGoal,
    reviewDirection,
}: Props) {
    const route = useRoute();

    return (
        <>
            <Head title="Review" />
            <div className="mx-auto flex max-w-lg flex-col gap-6 p-4 md:p-6">
                <div className="text-center">
                    <h1 className="font-word text-2xl font-semibold">SRS review</h1>
                    <p className="text-sm text-muted-foreground">
                        {reviewDirection === 'word_to_meaning'
                            ? 'Word → meaning'
                            : 'Meaning → word'}
                    </p>
                </div>

                <Card>
                    <CardHeader className="items-center">
                        <CardTitle className="flex items-center gap-2 text-base">
                            <RotateCcw className="size-4 text-sage" />
                            Due now
                        </CardTitle>
                    </CardHeader>
                    <CardContent className="flex flex-col items-center gap-6">
                        <ProgressRing
                            value={Math.min(dueCount, dailyReviewGoal)}
                            max={dailyReviewGoal}
                            size={120}
                            label="Due reviews"
                        />
                        <p className="text-3xl font-semibold tabular-nums">
                            {dueCount}
                            <span className="text-base font-normal text-muted-foreground">
                                {' '}
                                cards waiting
                            </span>
                        </p>
                        <Button
                            asChild
                            size="lg"
                            className="w-full"
                            disabled={dueCount === 0}
                        >
                            <Link href={route('review.session')}>
                                {dueCount === 0 ? 'Nothing due' : 'Start review'}
                            </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

ReviewIndex.layout = {
    breadcrumbs: [{ title: 'Review', href: '/review' }],
};