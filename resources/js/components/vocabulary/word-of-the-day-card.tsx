import { Link } from '@inertiajs/react';
import { Sparkles } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { useRoute } from '@/hooks/use-route';
import type { WordSummary } from '@/types';

type Props = {
    word: WordSummary | null;
    className?: string;
};

export function WordOfTheDayCard({ word, className }: Props) {
    const route = useRoute();

    if (! word) {
        return (
            <Card className={className}>
                <CardHeader>
                    <CardTitle className="flex items-center gap-2 text-base">
                        <Sparkles className="size-4 text-amber-warm" />
                        Word of the day
                    </CardTitle>
                    <CardDescription>
                        Add a few words to your deck to unlock today&apos;s pick.
                    </CardDescription>
                </CardHeader>
                <CardFooter>
                    <Button asChild size="sm">
                        <Link href={route('vocabulary.create')}>Add a word</Link>
                    </Button>
                </CardFooter>
            </Card>
        );
    }

    return (
        <Card className={`border-amber-warm/30 bg-gradient-to-br from-amber-warm/10 to-card ${className ?? ''}`}>
            <CardHeader>
                <CardTitle className="flex items-center gap-2 text-base">
                    <Sparkles className="size-4 text-amber-warm" />
                    Word of the day
                </CardTitle>
                <CardDescription>Take a moment with this headword.</CardDescription>
            </CardHeader>
            <CardContent className="space-y-2">
                <p className="font-word text-3xl font-semibold tracking-tight">
                    {word.word}
                </p>
                <p className="text-sm leading-relaxed text-muted-foreground">
                    {word.meaning}
                </p>
                <Badge variant="secondary" className="capitalize">
                    {word.part_of_speech.replace('_', ' ')}
                </Badge>
            </CardContent>
            <CardFooter className="gap-2">
                <Button asChild size="sm" variant="secondary">
                    <Link
                        href={route('vocabulary.edit', { vocabulary: word.id })}
                    >
                        Open card
                    </Link>
                </Button>
                <Button asChild size="sm">
                    <Link href={route('study.today')}>Study flow</Link>
                </Button>
            </CardFooter>
        </Card>
    );
}