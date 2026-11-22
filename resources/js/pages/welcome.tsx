import { Head, Link, usePage } from '@inertiajs/react';
import { BookOpen, Sparkles } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { useRoute } from '@/hooks/use-route';

export default function Welcome() {
    const route = useRoute();
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Welcome" />
            <div className="flex min-h-screen flex-col bg-background">
                <header className="flex items-center justify-end gap-3 p-6">
                    {auth.user ? (
                        <Button asChild variant="secondary">
                            <Link href={route('dashboard')}>Dashboard</Link>
                        </Button>
                    ) : (
                        <Button asChild>
                            <Link href={route('login')}>Log in</Link>
                        </Button>
                    )}
                </header>

                <main className="mx-auto flex max-w-3xl flex-1 flex-col items-center justify-center gap-8 px-6 pb-20 text-center">
                    <WelcomeHero />
                    <div className="flex flex-wrap justify-center gap-3">
                        {auth.user ? (
                            <>
                                <Button asChild size="lg" className="gap-2">
                                    <Link href={route('study.today')}>
                                        <Sparkles className="size-4" />
                                        Start my day
                                    </Link>
                                </Button>
                                <Button asChild size="lg" variant="outline">
                                    <Link href={route('vocabulary.index')}>
                                        Browse vocabulary
                                    </Link>
                                </Button>
                            </>
                        ) : (
                            <Button asChild size="lg">
                                <Link href={route('login')}>Log in to study</Link>
                            </Button>
                        )}
                    </div>
                </main>
            </div>
        </>
    );
}

function WelcomeHero() {
    return (
        <div className="space-y-4">
            <div className="mx-auto flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                <BookOpen className="size-7" />
            </div>
            <h1 className="font-word text-4xl font-semibold tracking-tight sm:text-5xl">
                Grow your vocabulary, one word at a time
            </h1>
            <p className="text-base text-muted-foreground sm:text-lg">
                Spaced reviews, warm study sessions, and gentle streaks — built
                for learners, not spreadsheets.
            </p>
        </div>
    );
}