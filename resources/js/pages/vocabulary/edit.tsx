import { Form, Head, Link } from '@inertiajs/react';
import VocabularyForm from '@/pages/vocabulary/form';
import { Button } from '@/components/ui/button';
import { useRoute } from '@/hooks/use-route';
import type { CategoryRef, TagRef, Word } from '@/types';

type Props = {
    word: Word;
    categories: CategoryRef[];
    tags: TagRef[];
};

export default function VocabularyEdit({ word, categories, tags }: Props) {
    const route = useRoute();

    return (
        <>
            <Head title={`Edit — ${word.word}`} />
            <div className="mx-auto flex max-w-2xl flex-col gap-6 p-4 md:p-6">
                <EditHeader word={word} route={route} />
                <VocabularyForm
                    action={route('vocabulary.update', { vocabulary: word.id })}
                    method="put"
                    word={word}
                    categories={categories}
                    tags={tags}
                    submitLabel="Update word"
                />
                <Form
                    action={route('vocabulary.destroy', { vocabulary: word.id })}
                    method="delete"
                >
                    {({ processing }) => (
                        <Button
                            type="submit"
                            variant="destructive"
                            disabled={processing}
                        >
                            Delete word
                        </Button>
                    )}
                </Form>
            </div>
        </>
    );
}

function EditHeader({
    word,
    route,
}: {
    word: Word;
    route: ReturnType<typeof useRoute>;
}) {
    return (
        <div className="flex items-start justify-between gap-4">
            <div>
                <h1 className="font-word text-2xl font-semibold">
                    {word.word}
                </h1>
                <p className="text-sm text-muted-foreground">Edit this card</p>
            </div>
            <Button asChild variant="outline" size="sm">
                <Link href={route('vocabulary.index')}>Back</Link>
            </Button>
        </div>
    );
}

VocabularyEdit.layout = {
    breadcrumbs: [
        { title: 'Vocabulary', href: '/vocabulary' },
        { title: 'Edit', href: '#' },
    ],
};