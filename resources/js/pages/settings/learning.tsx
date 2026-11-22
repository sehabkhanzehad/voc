import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import Heading from '@/components/heading';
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
import { useRoute } from '@/hooks/use-route';
import type { LearningProfile, ReviewDirection } from '@/types';

type Props = {
    profile: LearningProfile;
    quizTypes: string[];
    defaultSrsIntervals: number[];
};

export default function LearningSettings({
    profile,
    quizTypes,
    defaultSrsIntervals,
}: Props) {
    const route = useRoute();
    const [reviewDirection, setReviewDirection] = useState<ReviewDirection>(
        profile.review_direction,
    );
    const [quizSelection, setQuizSelection] = useState<string[]>(
        profile.preferred_quiz_types ?? [],
    );

    const toggleQuizType = (type: string) => {
        setQuizSelection((current) =>
            current.includes(type)
                ? current.filter((item) => item !== type)
                : [...current, type],
        );
    };

    const intervals =
        profile.srs_intervals?.length > 0
            ? profile.srs_intervals
            : defaultSrsIntervals;

    return (
        <>
            <Head title="Learning settings" />

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title="Learning"
                    description="Goals, review direction, and SRS intervals"
                />

                <Form
                    action={route('settings.learning.update')}
                    method="put"
                    options={{ preserveScroll: true }}
                    className="space-y-8"
                >
                    {({ processing, errors }) => (
                        <>
                            <section className="space-y-4">
                                <h2 className="text-sm font-medium">Daily goals</h2>
                                <div className="grid gap-4 sm:grid-cols-3">
                                    <GoalField
                                        id="daily_word_goal"
                                        label="Words / day"
                                        defaultValue={profile.daily_word_goal}
                                        error={errors.daily_word_goal}
                                    />
                                    <GoalField
                                        id="daily_review_goal"
                                        label="Reviews / day"
                                        defaultValue={profile.daily_review_goal}
                                        error={errors.daily_review_goal}
                                    />
                                    <GoalField
                                        id="max_new_words_per_day"
                                        label="Max new words"
                                        defaultValue={profile.max_new_words_per_day}
                                        error={errors.max_new_words_per_day}
                                    />
                                </div>
                            </section>

                            <section className="space-y-4">
                                <h2 className="text-sm font-medium">Review</h2>
                                <div className="grid gap-2">
                                    <Label>Card direction</Label>
                                    <Select
                                        value={reviewDirection}
                                        onValueChange={(value) =>
                                            setReviewDirection(value as ReviewDirection)
                                        }
                                    >
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="word_to_meaning">
                                                Word → meaning
                                            </SelectItem>
                                            <SelectItem value="meaning_to_word">
                                                Meaning → word
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <input
                                        type="hidden"
                                        name="review_direction"
                                        value={reviewDirection}
                                    />
                                </div>
                            </section>

                            <section className="space-y-4">
                                <h2 className="text-sm font-medium">
                                    SRS intervals (days)
                                </h2>
                                <div className="flex flex-wrap gap-2">
                                    {intervals.map((days, index) => (
                                        <Input
                                            key={index}
                                            name={`srs_intervals[${index}]`}
                                            type="number"
                                            min={0}
                                            max={365}
                                            defaultValue={days}
                                            className="w-20"
                                        />
                                    ))}
                                </div>
                            </section>

                            <section className="space-y-4">
                                <h2 className="text-sm font-medium">
                                    Preferred quiz types
                                </h2>
                                <div className="flex flex-wrap gap-2">
                                    {quizTypes.map((type) => (
                                        <Button
                                            key={type}
                                            type="button"
                                            size="sm"
                                            variant={
                                                quizSelection.includes(type)
                                                    ? 'default'
                                                    : 'outline'
                                            }
                                            onClick={() => toggleQuizType(type)}
                                            className="capitalize"
                                        >
                                            {type.replaceAll('_', ' ')}
                                        </Button>
                                    ))}
                                </div>
                                {quizSelection.map((type) => (
                                    <input
                                        key={type}
                                        type="hidden"
                                        name="preferred_quiz_types[]"
                                        value={type}
                                    />
                                ))}
                            </section>

                            <section className="space-y-3">
                                <SettingsToggle
                                    id="browser_notifications"
                                    label="Browser notifications"
                                    defaultChecked={profile.browser_notifications}
                                />
                                <SettingsToggle
                                    id="focus_timer_enabled"
                                    label="Focus timer"
                                    defaultChecked={profile.focus_timer_enabled}
                                />
                            </section>

                            <Button type="submit" disabled={processing}>
                                {processing && <Spinner />}
                                Save learning settings
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

function GoalField({
    id,
    label,
    defaultValue,
    error,
}: {
    id: string;
    label: string;
    defaultValue: number;
    error?: string;
}) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={id}>{label}</Label>
            <Input
                id={id}
                name={id}
                type="number"
                min={1}
                defaultValue={defaultValue}
            />
            <InputError message={error} />
        </div>
    );
}

function SettingsToggle({
    id,
    label,
    defaultChecked,
}: {
    id: string;
    label: string;
    defaultChecked: boolean;
}) {
    return (
        <div className="flex items-center gap-2">
            <Checkbox id={id} name={id} defaultChecked={defaultChecked} value="1" />
            <Label htmlFor={id}>{label}</Label>
        </div>
    );
}

LearningSettings.layout = {
    breadcrumbs: [{ title: 'Learning', href: '/settings/learning' }],
};