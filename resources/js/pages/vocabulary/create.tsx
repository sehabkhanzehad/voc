import { Head, Link } from '@inertiajs/react';
import VocabularyForm from '@/pages/vocabulary/form';
import { Button } from '@/components/ui/button';
import { useRoute } from '@/hooks/use-route';
import type { CategoryRef, TagRef } from '@/types';

type Props = {
    categories: CategoryRef[];
    tags: TagRef[];
};

export default function VocabularyCreate({ categories, tags }: Props) {
    const route = useRoute();

    return (
        <>
            <Head title="Add word" />
            <div className="mx-auto flex max-w-2xl flex-col gap-6 p-4 md:p-6">
                <CreateHeader route={route} />
                <VocabularyForm
                    action={route('vocabulary.store')}
                    method="post"
                    categories={categories}
                    tags={tags}
                    submitLabel="Save word"
                />
            </div>
        </>
    );
}

function CreateHeader({ route }: { route: ReturnType<typeof useRoute> }) {
    return (
        <div className="flex items-start justify-between gap-4">
            <div>
                <h1 className="font-word text-2xl font-semibold">New word</h1>
                <p className="text-sm text-muted-foreground">
                    Capture the headword and a meaning you&apos;ll remember.
                </p>
            </div>
            <Button asChild variant="outline" size="sm">
                <Link href={route('vocabulary.index')}>Back</Link>
            </Button>
        </div>
    );
}

VocabularyCreate.layout = {
    breadcrumbs: [
        { title: 'Vocabulary', href: '/vocabulary' },
        { title: 'Add word', href: '/vocabulary/create' },
    ],
};