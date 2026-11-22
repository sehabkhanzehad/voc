import { cn } from '@/lib/utils';

type Props = {
    value: number;
    max: number;
    size?: number;
    stroke?: number;
    label?: string;
    className?: string;
};

export function ProgressRing({
    value,
    max,
    size = 88,
    stroke = 8,
    label,
    className,
}: Props) {
    const safeMax = Math.max(1, max);
    const ratio = Math.min(1, value / safeMax);
    const radius = (size - stroke) / 2;
    const circumference = 2 * Math.PI * radius;
    const offset = circumference * (1 - ratio);

    return (
        <div
            className={cn('relative inline-flex items-center justify-center', className)}
            style={{ width: size, height: size }}
            role="progressbar"
            aria-valuenow={value}
            aria-valuemin={0}
            aria-valuemax={safeMax}
            aria-label={label}
        >
            <svg width={size} height={size} className="-rotate-90">
                <circle
                    cx={size / 2}
                    cy={size / 2}
                    r={radius}
                    fill="none"
                    stroke="currentColor"
                    strokeWidth={stroke}
                    className="text-muted/40"
                />
                <circle
                    cx={size / 2}
                    cy={size / 2}
                    r={radius}
                    fill="none"
                    stroke="currentColor"
                    strokeWidth={stroke}
                    strokeDasharray={circumference}
                    strokeDashoffset={offset}
                    strokeLinecap="round"
                    className="text-primary transition-[stroke-dashoffset] duration-500"
                />
            </svg>
            <div className="absolute inset-0 flex flex-col items-center justify-center text-center">
                <span className="font-word text-lg font-semibold leading-none">
                    {value}
                </span>
                <span className="text-[10px] uppercase tracking-wide text-muted-foreground">
                    / {safeMax}
                </span>
            </div>
        </div>
    );
}