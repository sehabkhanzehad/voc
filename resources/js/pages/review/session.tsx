import { Form, Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import { Flashcard } from '@/components/vocabulary/flashcard';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useRoute } from '@/hooks/use-route';
import type { ReviewQueueItem, ReviewRating } from '@/types';

type Props = {
    queue: ReviewQueueItem[];
    dueRemaining: number;
};

const RATINGS: { value: ReviewRating; label: string; wasCorrect: boolean }[] = [
    { value: 'easy', label: 'Easy', wasCorrect: true },
    { value: 'medium', label: 'Good', wasCorrect: true },
    { value: 'hard', label: 'Hard', wasCorrect: false },
];

export default function ReviewSession({ queue, dueRemaining }: Props) {
    const route = useRoute();
    const [index, setIndex] = useState(0);
    const [revealed, setRevealed] = useState(false);

    const current = queue[index];

    if (queue.length === 0) {
        return (
            <>
                <Head title="Review" />
                <div className="mx-auto max-w-md p-8 text-center">
                    <p className="font-word text-2xl font-semibold">All clear!</p>
                    <p className="mt-2 text-muted-foreground">
                        No cards due right now. Come back later.
                    </p>
                    <Button asChild className="mt-6">
                        <Link href={route('review.index')}>Back</Link>
                    </Button>
                </div>
            </>
        );
    }

    if (! current) {
        return (
            <>
                <Head title="Review complete" />
                <div className="mx-auto max-w-md p-8 text-center">
                    <p className="font-word text-2xl font-semibold">Session done</p>
                    <p className="mt-2 text-sm text-muted-foreground">
                        {dueRemaining} still due overall.
                    </p>
                    <div className="mt-6 flex justify-center gap-2">
                        <Button
                            onClick={() => {
                                router.reload({ only: ['queue', 'dueRemaining'] });
                                setIndex(0);
                                setRevealed(false);
                            }}
                        >
                            Load more
                        </Button>
                        <Button asChild variant="outline">
                            <Link href={route('review.index')}>Finish</Link>
                        </Button>
                    </div>
                </div>
            </>
        );
    }

    const back = 'How well did you remember it? Rate below.';

    return (
        <>
            <Head title="Review session" />
            <div className="mx-auto flex max-w-xl flex-col gap-6 p-4 md:p-6">
                <p className="text-center text-sm text-muted-foreground">
                    Card {index + 1} of {queue.length}
                </p>

                <Flashcard
                    front={current.prompt}
                    back={back}
                    hint={current.answer_hint}
                    badges={
                        current.meta.is_leech
                            ? ['leech', `stage ${current.meta.srs_stage ?? 0}`]
                            : [`stage ${current.meta.srs_stage ?? 0}`]
                    }
                    onReveal={() => setRevealed(true)}
                />

                {revealed ? (
                    <div className="grid gap-2 sm:grid-cols-3">
                        {RATINGS.map((rating) => (
                            <Form
                                key={rating.value}
                                action={route('review.rate')}
                                method="post"
                                options={{ preserveScroll: true }}
                                onSuccess={() => {
                                    setRevealed(false);
                                    setIndex((value) => value + 1);
                                }}
                            >
                                {({ processing }) => (
                                    <>
                                        <input
                                            type="hidden"
                                            name="word_id"
                                            value={current.id}
                                        />
                                        <input
                                            type="hidden"
                                            name="rating"
                                            value={rating.value}
                                        />
                                        <input
                                            type="hidden"
                                            name="was_correct"
                                            value={rating.wasCorrect ? '1' : '0'}
                                        />
                                        <Button
                                            type="submit"
                                            variant={
                                                rating.value === 'hard'
                                                    ? 'outline'
                                                    : 'default'
                                            }
                                            className="w-full"
                                            disabled={processing}
                                        >
                                            {processing ? <Spinner /> : null}
                                            {rating.label}
                                        </Button>
                                    </>
                                )}
                            </Form>
                        ))}
                    </div>
                ) : null}
            </div>
        </>
    );
}

ReviewSession.layout = {
    breadcrumbs: [
        { title: 'Review', href: '/review' },
        { title: 'Session', href: '#' },
    ],
};