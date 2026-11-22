import { Form } from '@inertiajs/react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import type {
    CategoryRef,
    LearningStatus,
    PartOfSpeech,
    TagRef,
    Word,
} from '@/types';

const PARTS_OF_SPEECH: PartOfSpeech[] = [
    'noun',
    'verb',
    'adjective',
    'adverb',
    'phrase',
    'other',
];

const LEARNING_STATUSES: LearningStatus[] = ['new', 'learning', 'mastered'];

type Props = {
    action: string;
    method: 'post' | 'put';
    word?: Word;
    categories: CategoryRef[];
    tags: TagRef[];
    submitLabel: string;
};

export default function VocabularyForm({
    action,
    method,
    word,
    categories,
    tags,
    submitLabel,
}: Props) {
    const [partOfSpeech, setPartOfSpeech] = useState<PartOfSpeech>(
        word?.part_of_speech ?? 'noun',
    );
    const [learningStatus, setLearningStatus] = useState<LearningStatus>(
        word?.learning_status ?? 'new',
    );
    const [categoryId, setCategoryId] = useState<string>(
        word?.category?.id ? String(word.category.id) : '',
    );
    const [selectedTags, setSelectedTags] = useState<number[]>(
        word?.tags.map((tag) => tag.id) ?? [],
    );

    const toggleTag = (id: number) => {
        setSelectedTags((current) =>
            current.includes(id)
                ? current.filter((tagId) => tagId !== id)
                : [...current, id],
        );
    };

    return (
        <Form action={action} method={method} className="space-y-8">
            {({ processing, errors }) => (
                <>
                    <section className="space-y-4 rounded-xl border bg-card p-6">
                        <div className="grid gap-2">
                            <Label htmlFor="word">Headword</Label>
                            <Input
                                id="word"
                                name="word"
                                defaultValue={word?.word}
                                className="font-word text-lg"
                                required
                                placeholder="e.g. ephemeral"
                            />
                            <InputError message={errors.word} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="meaning">Meaning</Label>
                            <textarea
                                id="meaning"
                                name="meaning"
                                defaultValue={word?.meaning}
                                required
                                rows={3}
                                placeholder="Definition in your own words"
                                className="border-input bg-background ring-offset-background placeholder:text-muted-foreground focus-visible:ring-ring flex min-h-[80px] w-full rounded-md border px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none"
                            />
                            <InputError message={errors.meaning} />
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <FieldSelect
                                label="Part of speech"
                                value={partOfSpeech}
                                onValueChange={(value: string) =>
                                    setPartOfSpeech(value as PartOfSpeech)
                                }
                                items={PARTS_OF_SPEECH}
                                name="part_of_speech"
                                error={errors.part_of_speech}
                            />
                            <FieldSelect
                                label="Learning status"
                                value={learningStatus}
                                onValueChange={(value: string) =>
                                    setLearningStatus(value as LearningStatus)
                                }
                                items={LEARNING_STATUSES}
                                name="learning_status"
                                error={errors.learning_status}
                            />
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="grid gap-2">
                                <Label>Category</Label>
                                <Select
                                    value={categoryId || undefined}
                                    onValueChange={setCategoryId}
                                >
                                    <SelectTrigger>
                                        <SelectValue placeholder="Optional" />
                                    </SelectTrigger>
                                    <SelectContent>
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
                                <input
                                    type="hidden"
                                    name="category_id"
                                    value={categoryId}
                                />
                                <InputError message={errors.category_id} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="difficulty">
                                    Difficulty (1–5)
                                </Label>
                                <Input
                                    id="difficulty"
                                    name="difficulty"
                                    type="number"
                                    min={1}
                                    max={5}
                                    defaultValue={word?.difficulty ?? 3}
                                />
                                <InputError message={errors.difficulty} />
                            </div>
                        </div>

                        <TagPicker
                            tags={tags}
                            selected={selectedTags}
                            onToggle={toggleTag}
                        />

                        <div className="flex items-center gap-2">
                            <Checkbox
                                id="is_favorite"
                                name="is_favorite"
                                defaultChecked={word?.is_favorite ?? false}
                                value="1"
                            />
                            <Label htmlFor="is_favorite">Mark as favorite</Label>
                        </div>
                    </section>

                    <section className="space-y-4 rounded-xl border bg-card p-6">
                        <h2 className="text-sm font-medium text-muted-foreground">
                            Memory hooks
                        </h2>
                        <div className="grid gap-2">
                            <Label htmlFor="mnemonic">Mnemonic</Label>
                            <textarea
                                id="mnemonic"
                                name="mnemonic"
                                defaultValue={word?.mnemonic ?? ''}
                                rows={2}
                                className="border-input bg-background ring-offset-background flex w-full rounded-md border px-3 py-2 text-sm focus-visible:ring-2 focus-visible:outline-none"
                            />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="personal_note">Personal note</Label>
                            <textarea
                                id="personal_note"
                                name="personal_note"
                                defaultValue={word?.personal_note ?? ''}
                                rows={2}
                                className="border-input bg-background flex w-full rounded-md border px-3 py-2 text-sm focus-visible:outline-none"
                            />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="collocations">Collocations</Label>
                            <textarea
                                id="collocations"
                                name="collocations"
                                defaultValue={word?.collocations ?? ''}
                                rows={2}
                                className="border-input bg-background flex w-full rounded-md border px-3 py-2 text-sm focus-visible:outline-none"
                            />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="pronunciation_url">Pronunciation URL</Label>
                            <Input
                                id="pronunciation_url"
                                name="pronunciation_url"
                                type="url"
                                defaultValue={word?.pronunciation_url ?? ''}
                            />
                            <InputError message={errors.pronunciation_url} />
                        </div>
                    </section>

                    <div className="flex justify-end gap-3">
                        <Button type="submit" disabled={processing}>
                            {processing && <Spinner />}
                            {submitLabel}
                        </Button>
                    </div>
                </>
            )}
        </Form>
    );
}

function FieldSelect({
    label,
    value,
    onValueChange,
    items,
    name,
    error,
}: {
    label: string;
    value: string;
    onValueChange: (value: string) => void;
    items: string[];
    name: string;
    error?: string;
}) {
    return (
        <div className="grid gap-2">
            <Label>{label}</Label>
            <Select value={value} onValueChange={onValueChange}>
                <SelectTrigger>
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    {items.map((item) => (
                        <SelectItem key={item} value={item} className="capitalize">
                            {item}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
            <input type="hidden" name={name} value={value} />
            <InputError message={error} />
        </div>
    );
}

function TagPicker({
    tags,
    selected,
    onToggle,
}: {
    tags: TagRef[];
    selected: number[];
    onToggle: (id: number) => void;
}) {
    return (
        <div className="grid gap-2">
            <Label>Tags</Label>
            <div className="flex flex-wrap gap-2">
                {tags.length === 0 ? (
                    <p className="text-sm text-muted-foreground">No tags yet.</p>
                ) : (
                    tags.map((tag) => {
                        const active = selected.includes(tag.id);
                        return (
                            <Button
                                key={tag.id}
                                type="button"
                                size="sm"
                                variant={active ? 'default' : 'outline'}
                                onClick={() => onToggle(tag.id)}
                            >
                                {tag.name}
                            </Button>
                        );
                    })
                )}
            </div>
            {selected.map((tagId) => (
                <input key={tagId} type="hidden" name="tag_ids[]" value={tagId} />
            ))}
        </div>
    );
}