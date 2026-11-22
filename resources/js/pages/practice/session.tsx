import { Form, Head, Link } from '@inertiajs/react';
import { useState } from 'react';
import { Flashcard } from '@/components/vocabulary/flashcard';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import InputError from '@/components/input-error';
import { useRoute } from '@/hooks/use-route';
import type { QuizAttempt, QuizSessionSummary } from '@/types';

type Props = {
    session: QuizSessionSummary;
    attempts: QuizAttempt[];
};

export default function PracticeSession({ session, attempts }: Props) {
    const route = useRoute();
    const [currentIndex, setCurrentIndex] = useState(() =>
        Math.max(
            0,
            attempts.findIndex((attempt) => ! attempt.answered),
        ),
    );

    const current = attempts[currentIndex];
    const answeredCount = attempts.filter((a) => a.answered).length;
    const isComplete = session.completed_at !== null;

    const prompt = current?.prompt ?? {};
    const isMc =
        current?.question_type === 'multiple_choice_meaning' &&
        Array.isArray((prompt as { options?: string[] }).options);

    return (
        <>
            <Head title="Practice session" />
            <div className="mx-auto flex max-w-xl flex-col gap-6 p-4 md:p-6">
                <SessionHeader
                    session={session}
                    answeredCount={answeredCount}
                    route={route}
                />

                {isComplete ? (
                    <SessionComplete session={session} route={route} />
                ) : current ? (
                    <section className="space-y-4">
                        <div className="flex items-center justify-between text-sm text-muted-foreground">
                            <span>
                                Question {currentIndex + 1} of {attempts.length}
                            </span>
                            <Badge variant="outline" className="capitalize">
                                {current.question_type.replaceAll('_', ' ')}
                            </Badge>
                        </div>

                        {! isMc ? (
                            <Flashcard
                                key={current.id}
                                front={String((prompt as { text?: string }).text ?? current.word?.word ?? '')}
                                back={current.word?.meaning ?? ''}
                                hint={current.word?.part_of_speech}
                            />
                        ) : null}

                        <Form
                            action={route('practice.sessions.answer', {
                                quizSession: session.id,
                            })}
                            method="post"
                            options={{ preserveScroll: true }}
                            className="space-y-3"
                            onSuccess={() => {
                                const next = attempts.findIndex(
                                    (attempt, index) =>
                                        index > currentIndex && ! attempt.answered,
                                );
                                if (next >= 0) {
                                    setCurrentIndex(next);
                                }
                            }}
                        >
                            {({ processing, errors }) => (
                                <>
                                    <input
                                        type="hidden"
                                        name="attempt_id"
                                        value={current.id}
                                    />
                                    {isMc ? (
                                        <McOptions
                                            options={(prompt as { options: string[] }).options}
                                            processing={processing}
                                        />
                                    ) : (
                                        <div className="grid gap-2">
                                            <Input
                                                name="answer"
                                                placeholder="Type your answer"
                                                required
                                                disabled={current.answered}
                                                defaultValue={current.user_answer ?? ''}
                                            />
                                            <InputError message={errors.answer} />
                                        </div>
                                    )}
                                    {! current.answered ? (
                                        <Button
                                            type="submit"
                                            className="w-full"
                                            disabled={processing}
                                        >
                                            {processing && <Spinner />}
                                            Submit answer
                                        </Button>
                                    ) : (
                                        <AnswerFeedback attempt={current} />
                                    )}
                                </>
                            )}
                        </Form>

                        {answeredCount === attempts.length ? (
                            <Form
                                action={route('practice.sessions.complete', {
                                    quizSession: session.id,
                                })}
                                method="post"
                            >
                                {({ processing }) => (
                                    <Button
                                        type="submit"
                                        className="w-full"
                                        disabled={processing}
                                    >
                                        {processing && <Spinner />}
                                        Finish session
                                    </Button>
                                )}
                            </Form>
                        ) : null}
                    </section>
                ) : (
                    <p className="text-center text-muted-foreground">
                        No questions in this session.
                    </p>
                )}
            </div>
        </>
    );
}

function McOptions({
    options,
    processing,
}: {
    options: string[];
    processing: boolean;
}) {
    const [selected, setSelected] = useState('');

    return (
        <div className="grid gap-2">
            {options.map((option) => (
                <Button
                    key={option}
                    type="submit"
                    name="answer"
                    value={option}
                    variant={selected === option ? 'default' : 'outline'}
                    className="h-auto justify-start py-3 text-left whitespace-normal"
                    disabled={processing}
                    onClick={() => setSelected(option)}
                >
                    {option}
                </Button>
            ))}
        </div>
    );
}

function AnswerFeedback({ attempt }: { attempt: QuizAttempt }) {
    return (
        <p
            className={
                attempt.is_correct
                    ? 'text-center text-sm font-medium text-primary'
                    : 'text-center text-sm font-medium text-destructive'
            }
        >
            {attempt.is_correct ? 'Correct!' : 'Not quite — keep going.'}
        </p>
    );
}

function SessionHeader({
    session,
    answeredCount,
    route,
}: {
    session: QuizSessionSummary;
    answeredCount: number;
    route: ReturnType<typeof useRoute>;
}) {
    return (
        <div className="flex items-center justify-between gap-4">
            <div>
                <h1 className="font-word text-xl font-semibold capitalize">
                    {session.mode} practice
                </h1>
                <p className="text-sm text-muted-foreground">
                    {answeredCount}/{session.total} answered
                </p>
            </div>
            <Button asChild variant="ghost" size="sm">
                <Link href={route('practice.index')}>Exit</Link>
            </Button>
        </div>
    );
}

function SessionComplete({
    session,
    route,
}: {
    session: QuizSessionSummary;
    route: ReturnType<typeof useRoute>;
}) {
    return <CardCompletion session={session} route={route} />;
}

function CardCompletion({
    session,
    route,
}: {
    session: QuizSessionSummary;
    route: ReturnType<typeof useRoute>;
}) {
    return (
        <div className="rounded-xl border bg-card p-8 text-center">
            <p className="font-word text-3xl font-semibold">
                {session.score}/{session.total}
            </p>
            <p className="mt-2 text-muted-foreground">
                +{session.xp_earned ?? 0} XP earned
            </p>
            <Button asChild className="mt-6">
                <Link href={route('practice.index')}>Back to practice</Link>
            </Button>
        </div>
    );
}

PracticeSession.layout = {
    breadcrumbs: [
        { title: 'Practice', href: '/practice' },
        { title: 'Session', href: '#' },
    ],
};