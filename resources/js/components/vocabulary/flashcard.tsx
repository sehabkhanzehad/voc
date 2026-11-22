import { useState } from 'react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardFooter } from '@/components/ui/card';
import { cn } from '@/lib/utils';

type Props = {
    front: string;
    back: string;
    hint?: string | null;
    badges?: string[];
    className?: string;
    onReveal?: () => void;
};

export function Flashcard({
    front,
    back,
    hint,
    badges = [],
    className,
    onReveal,
}: Props) {
    const [revealed, setRevealed] = useState(false);

    const handleReveal = () => {
        setRevealed(true);
        onReveal?.();
    };

    return (
        <Card
            className={cn(
                'min-h-[280px] border-primary/15 bg-card shadow-md transition-shadow hover:shadow-lg',
                className,
            )}
        >
            <CardContent className="flex min-h-[220px] flex-col items-center justify-center gap-3 p-8 text-center">
                {badges.length > 0 ? (
                    <div className="flex flex-wrap justify-center gap-2">
                        {badges.map((badge) => (
                            <Badge key={badge} variant="outline" className="capitalize">
                                {badge}
                            </Badge>
                        ))}
                    </div>
                ) : null}
                {! revealed ? (
                    <>
                        <p className="font-word text-4xl font-semibold tracking-tight">
                            {front}
                        </p>
                        {hint ? (
                            <p className="text-sm text-muted-foreground">{hint}</p>
                        ) : null}
                    </>
                ) : (
                    <div className="space-y-3">
                        <p className="font-word text-2xl text-muted-foreground line-through decoration-primary/30">
                            {front}
                        </p>
                        <p className="text-lg leading-relaxed">{back}</p>
                    </div>
                )}
            </CardContent>
            <CardFooter className="justify-center pb-6">
                {! revealed ? (
                    <Button type="button" onClick={handleReveal}>
                        Show answer
                    </Button>
                ) : (
                    <p className="text-xs text-muted-foreground">
                        Rate how well you knew this card below.
                    </p>
                )}
            </CardFooter>
        </Card>
    );
}