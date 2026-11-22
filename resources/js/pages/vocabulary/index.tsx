import { Head, Link, router } from '@inertiajs/react';
import { Heart, Pencil, Plus, Search } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Card, CardContent } from '@/components/ui/card';
import { useRoute } from '@/hooks/use-route';
import type {
    CategoryRef,
    Paginated,
    TagRef,
    Word,
    WordFilters,
} from '@/types';

type Props = {
    words: Paginated<Word>;
    filters: WordFilters;
    categories: CategoryRef[];
    tags: TagRef[];
};

export default function VocabularyIndex({
    words,
    filters,
    categories,
    tags,
}: Props) {
    const route = useRoute();

    const applyFilters = (patch: Partial<WordFilters>) => {
        router.get(
            route('vocabulary.index'),
            { ...filters, ...patch },
            { preserveState: true, replace: true },
        );
    };

    return (
        <>
            <Head title="Vocabulary" />

            <div className="flex flex-1 flex-col gap-6 p-4 md:p-6">
                <VocabularyHeader route={route} />

                <div className="flex flex-col gap-3 rounded-xl border bg-card p-4 lg:flex-row lg:items-end">
                    <div className="relative flex-1">
                        <Search className="text-muted-foreground absolute top-2.5 left-2.5 size-4" />
                        <Input
                            defaultValue={filters.search ?? ''}
                            placeholder="Search words or meanings"
                            className="pl-9"
                            onKeyDown={(event) => {
                                if (event.key === 'Enter') {
                                    applyFilters({
                                        search: event.currentTarget.value,
                                    });
                                }
                            }}
                        />
                    </div>
                    <Select
                        value={filters.learning_status ?? 'all'}
                        onValueChange={(value) =>
                            applyFilters({
                                learning_status:
                                    value === 'all'
                                        ? null
                                        : (value as WordFilters['learning_status']),
                            })
                        }
                    >
                        <SelectTrigger className="w-full lg:w-40">
                            <SelectValue placeholder="Status" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All statuses</SelectItem>
                            <SelectItem value="new">New</SelectItem>
                            <SelectItem value="learning">Learning</SelectItem>
                            <SelectItem value="mastered">Mastered</SelectItem>
                        </SelectContent>
                    </Select>
                    <Select
                        value={
                            filters.category_id
                                ? String(filters.category_id)
                                : 'all'
                        }
                        onValueChange={(value) =>
                            applyFilters({
                                category_id:
                                    value === 'all' ? null : Number(value),
                            })
                        }
                    >
                        <SelectTrigger className="w-full lg:w-44">
                            <SelectValue placeholder="Category" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All categories</SelectItem>
                            {categories.map((category) => (
                                <SelectItem
                                    key={category.id}
                                    value={String(category.id)}
                                >
                                    {category.name}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                    <Select
                        value={filters.tag_id ? String(filters.tag_id) : 'all'}
                        onValueChange={(value) =>
                            applyFilters({
                                tag_id: value === 'all' ? null : Number(value),
                            })
                        }
                    >
                        <SelectTrigger className="w-full lg:w-36">
                            <SelectValue placeholder="Tag" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All tags</SelectItem>
                            {tags.map((tag) => (
                                <SelectItem key={tag.id} value={String(tag.id)}>
                                    {tag.name}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>

                <WordList words={words} route={route} />

                <Pagination links={words.links} />
            </div>
        </>
    );
}

function VocabularyHeader({ route }: { route: ReturnType<typeof useRoute> }) {
    return (
        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 className="font-word text-2xl font-semibold">Vocabulary</h1>
                <p className="text-sm text-muted-foreground">
                    Your personal lexicon — filter, favorite, and refine.
                </p>
            </div>
            <Button asChild className="gap-2">
                <Link href={route('vocabulary.create')}>
                    <Plus className="size-4" />
                    Add word
                </Link>
            </Button>
        </div>
    );
}

function WordList({
    words,
    route,
}: {
    words: Paginated<Word>;
    route: ReturnType<typeof useRoute>;
}) {
    if (words.data.length === 0) {
        return (
            <Card>
                <CardContent className="py-12 text-center text-muted-foreground">
                    No words match your filters.
                </CardContent>
            </Card>
        );
    }

    return (
        <ul className="divide-y rounded-xl border bg-card">
            {words.data.map((word) => (
                <li
                    key={word.id}
                    className="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div className="min-w-0 space-y-1">
                        <WordCell word={word} />
                        <p className="truncate text-sm text-muted-foreground">
                            {word.meaning}
                        </p>
                    </div>
                    <div className="flex shrink-0 items-center gap-2">
                        <Badge variant="secondary" className="capitalize">
                            {word.learning_status}
                        </Badge>
                        {word.is_leech ? (
                            <Badge variant="destructive">Leech</Badge>
                        ) : null}
                        <Button asChild size="icon" variant="ghost">
                            <Link
                                href={route('vocabulary.edit', {
                                    vocabulary: word.id,
                                })}
                            >
                                <Pencil className="size-4" />
                            </Link>
                        </Button>
                    </div>
                </li>
            ))}
        </ul>
    );
}

function WordCell({ word }: { word: Word }) {
    return (
        <div className="flex items-center gap-2">
            <span className="font-word text-lg font-medium">{word.word}</span>
            {word.is_favorite ? (
                <Heart className="size-3.5 fill-amber-warm text-amber-warm" />
            ) : null}
            {word.category ? (
                <Badge variant="outline" className="text-[10px]">
                    {word.category.name}
                </Badge>
            ) : null}
        </div>
    );
}

function Pagination({
    links,
}: {
    links: Paginated<Word>['links'];
}) {
  return (
    <div className="flex flex-wrap gap-2">
      {links.map((link, index) => {
        if (! link.url) {
          return (
            <span
              key={index}
              className="px-3 py-1 text-sm text-muted-foreground"
              dangerouslySetInnerHTML={{ __html: link.label }}
            />
          );
        }

        return (
          <Button key={index} asChild size="sm" variant={link.active ? 'default' : 'outline'}>
            <Link href={link.url} preserveState preserveScroll>
              <span dangerouslySetInnerHTML={{ __html: link.label }} />
            </Link>
          </Button>
        );
      })}
    </div>
  );
}

VocabularyIndex.layout = {
    breadcrumbs: [{ title: 'Vocabulary', href: '/vocabulary' }],
};