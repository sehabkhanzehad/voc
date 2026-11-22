import { Form, Head, Link } from '@inertiajs/react';
import { Brain, History } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { useRoute } from '@/hooks/use-route';
import type { QuizSessionSummary } from '@/types';
import { useState } from 'react';

type Props = {
    recentSessions: QuizSessionSummary[];
    wordPoolCount: number;
    modes: string[];
};

const MODE_LABELS: Record<string, string> = {
    quick: 'Quick drill',
    deep: 'Deep dive',
    category: 'By category',
    leeches: 'Leech rehab',
    favorites: 'Favorites',
};

export default function PracticeIndex({
    recentSessions,
    wordPoolCount,
    modes,
}: Props) {
    const route = useRoute();
    const [mode, setMode] = useState(modes[0] ?? 'quick');
    const [wordCount, setWordCount] = useState('8');

    return (
        <>
            <Head title="Practice" />
            <div className="flex flex-1 flex-col gap-6 p-4 md:p-6">
                <div>
                    <h1 className="font-word text-2xl font-semibold">Practice</h1>
                    <p className="text-sm text-muted-foreground">
                        {wordPoolCount} words available in your pool.
                    </p>
                </div>

                <div className="grid gap-6 lg:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2 text-base">
                                <Brain className="size-4 text-primary" />
                                New session
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <Form
                                action={route('practice.sessions.store')}
                                method="post"
                                className="space-y-4"
                            >
                                {({ processing, errors }) => (
                                    <>
                                        <div className="grid gap-2">
                                            <Label>Mode</Label>
                                            <Select value={mode} onValueChange={setMode}>
                                                <SelectTrigger>
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {modes.map((item) => (
                                                        <SelectItem key={item} value={item}>
                                                            {MODE_LABELS[item] ?? item}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <input type="hidden" name="mode" value={mode} />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor="word_count">Questions</Label>
                                            <Select
                                                value={wordCount}
                                                onValueChange={setWordCount}
                                            >
                                                <SelectTrigger id="word_count">
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {['5', '8', '10', '15'].map((n) => (
                                                        <SelectItem key={n} value={n}>
                                                            {n} words
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <input
                                                type="hidden"
                                                name="word_count"
                                                value={wordCount}
                                            />
                                            {errors.word_count ? (
                                                <p className="text-sm text-destructive">
                                                    {errors.word_count}
                                                </p>
                                            ) : null}
                                        </div>
                                        <Button
                                            type="submit"
                                            disabled={processing || wordPoolCount === 0}
                                            className="w-full"
                                        >
                                            {processing && <Spinner />}
                                            Start practice
                                        </Button>
                                    </>
                                )}
                            </Form>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2 text-base">
                                <History className="size-4" />
                                Recent sessions
                            </CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-3">
                            {recentSessions.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    No sessions yet — start one on the left.
                                </p>
                            ) : (
                                recentSessions.map((session) => (
                                    <Link
                                        key={session.id}
                                        href={route('practice.sessions.show', {
                                            quizSession: session.id,
                                        })}
                                        className="flex items-center justify-between rounded-lg border p-3 transition-colors hover:bg-muted/50"
                                    >
                                        <div>
                                            <p className="font-medium capitalize">
                                                {MODE_LABELS[session.mode] ?? session.mode}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                {session.completed_at
                                                    ? 'Completed'
                                                    : 'In progress'}
                                            </p>
                                        </div>
                                        {session.completed_at ? (
                                            <Badge variant="secondary">
                                                {session.score}/{session.total}
                                            </Badge>
                                        ) : (
                                            <Badge>Open</Badge>
                                        )}
                                    </Link>
                                ))
                            )}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

PracticeIndex.layout = {
    breadcrumbs: [{ title: 'Practice', href: '/practice' }],
};