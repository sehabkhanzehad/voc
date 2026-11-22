import { Check } from 'lucide-react';
import { cn } from '@/lib/utils';

const STEP_LABELS: Record<string, string> = {
    word_of_day: 'Word of day',
    reviews: 'Reviews',
    new_words: 'New words',
    practice: 'Practice',
    journal: 'Journal',
};

type Props = {
    steps: string[];
    currentStep: string;
    completed: string[];
    className?: string;
};

export function StudyFlowStepper({
    steps,
    currentStep,
    completed,
    className,
}: Props) {
    return (
        <ol className={cn('flex flex-wrap gap-2', className)}>
            {steps.map((step, index) => {
                const done = completed.includes(step);
                const active = step === currentStep && ! done;

                return (
                    <li
                        key={step}
                        className={cn(
                            'flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-medium transition-colors',
                            done && 'border-primary/30 bg-primary/10 text-primary',
                            active && 'border-amber-warm/50 bg-amber-warm/15 text-foreground',
                            ! done && ! active && 'border-border bg-muted/50 text-muted-foreground',
                        )}
                    >
                        <span
                            className={cn(
                                'flex size-5 items-center justify-center rounded-full text-[10px]',
                                done && 'bg-primary text-primary-foreground',
                                active && 'bg-amber-warm text-foreground',
                                ! done && ! active && 'bg-background',
                            )}
                        >
                            {done ? (
                                <Check className="size-3" aria-hidden />
                            ) : (
                                index + 1
                            )}
                        </span>
                        {STEP_LABELS[step] ?? step}
                    </li>
                );
            })}
        </ol>
    );
}