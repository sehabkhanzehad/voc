import { Form, Head, Link } from '@inertiajs/react';
import { BookPlus, Brain, NotebookPen, RotateCcw, Sparkles } from 'lucide-react';
import { StudyFlowStepper } from '@/components/vocabulary/study-flow-stepper';
import { WordOfTheDayCard } from '@/components/vocabulary/word-of-the-day-card';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import { useRoute } from '@/hooks/use-route';
import type { StudySessionState, WordSummary } from '@/types';

type Props = {
    session: StudySessionState;
    wordOfDay: WordSummary | null;
    dueReviewsCount: number;
};

const STEP_ACTIONS: Record<
    string,
    { title: string; description: string; href?: string; icon: React.ComponentType<{ className?: string }> }
> = {
    word_of_day: {
        title: 'Word of the day',
        description: 'Read and reflect on today’s headword.',
        icon: Sparkles,
    },
    reviews: {
        title: 'Due reviews',
        description: 'Clear your SRS queue.',
        href: 'review.session',
        icon: RotateCcw,
    },
    new_words: {
        title: 'Add new words',
        description: 'Grow your deck with a few fresh entries.',
        href: 'vocabulary.create',
        icon: BookPlus,
    },
    practice: {
        title: 'Practice quiz',
        description: 'Short drill to reinforce memory.',
        href: 'practice.index',
        icon: Brain,
    },
    journal: {
        title: 'Journal',
        description: 'Note what clicked today — then mark complete.',
        icon: NotebookPen,
    },
};

export default function StudyToday({ session, wordOfDay, dueReviewsCount }: Props) {
    const route = useRoute();
    const step = session.current_step;

    return (
        <>
            <Head title="Start my day" />
            <div className="mx-auto flex max-w-2xl flex-col gap-6 p-4 md:p-6">
                <StudyTodayHeader session={session} />

                <StudyFlowStepper
                    steps={session.steps}
                    currentStep={session.current_step}
                    completed={session.steps_completed}
                />

                {session.is_complete ? (
                    <Card className="border-primary/20 bg-primary/5">
                        <CardContent className="py-10 text-center">
                            <p className="font-word text-2xl font-semibold">
                                Flow complete
                            </p>
                            <p className="mt-2 text-sm text-muted-foreground">
                                {session.duration_seconds
                                    ? `${Math.round(session.duration_seconds / 60)} min today`
                                    : 'Nice consistency.'}
                            </p>
                            <Button asChild className="mt-6">
                                <Link href={route('dashboard')}>Back to dashboard</Link>
                            </Button>
                        </CardContent>
                    </Card>
                ) : (
                    <StudyStepCard
                        step={step}
                        route={route}
                        wordOfDay={wordOfDay}
                        dueReviewsCount={dueReviewsCount}
                        session={session}
                    />
                )}
            </div>
        </>
    );
}

function StudyTodayHeader({ session }: { session: StudySessionState }) {
    return (
        <div>
            <h1 className="font-word text-2xl font-semibold">Start my day</h1>
            <p className="text-sm text-muted-foreground">
                Step {session.steps_completed.length + 1} of {session.steps.length}
            </p>
        </div>
    );
}

function StudyStepCard({
    step,
    route,
    wordOfDay,
    dueReviewsCount,
    session,
}: {
    step: string;
    route: ReturnType<typeof useRoute>;
    wordOfDay: WordSummary | null;
    dueReviewsCount: number;
    session: StudySessionState;
}) {
    const config = STEP_ACTIONS[step];

    if (! config) {
        return null;
    }

    const Icon = config.icon;

    return (
        <Card>
            <CardHeader>
                <CardTitle className="flex items-center gap-2 text-base">
                    <Icon className="size-4 text-primary" />
                    {config.title}
                </CardTitle>
            </CardHeader>
            <CardContent className="space-y-4">
                <p className="text-sm text-muted-foreground">{config.description}</p>

                {step === 'word_of_day' ? (
                    <WordOfTheDayCard word={wordOfDay} />
                ) : null}

                {step === 'reviews' ? (
                    <p className="text-sm">
                        <span className="font-semibold">{dueReviewsCount}</span> cards due
                    </p>
                ) : null}

                <div className="flex flex-wrap gap-2">
                    {config.href ? (
                        <Button asChild variant="secondary">
                            <Link href={route(config.href as Parameters<typeof route>[0])}>
                                Open
                            </Link>
                        </Button>
                    ) : null}
                    <Form action={route('study.today.step')} method="post">
                        {({ processing }) => (
                            <>
                                <input type="hidden" name="step" value={step} />
                                <Button type="submit" disabled={processing}>
                                    {processing && <Spinner />}
                                    Mark step complete
                                </Button>
                            </>
                        )}
                    </Form>
                </div>

                <p className="text-xs text-muted-foreground">
                    Current: {session.current_step.replaceAll('_', ' ')}
                </p>
            </CardContent>
        </Card>
    );
}

StudyToday.layout = {
    breadcrumbs: [{ title: 'Start my day', href: '/study/today' }],
};