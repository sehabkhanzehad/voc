<?php

namespace App\Http\Controllers\Vocabulary;

use App\Enums\LearningStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWordRequest;
use App\Http\Requests\UpdateWordRequest;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Word;
use App\Services\Gamification\AchievementUnlocker;
use App\Services\Gamification\StreakService;
use App\Services\Gamification\XpCalculator;
use App\Services\Vocabulary\DuplicateWordGuard;
use App\Services\Vocabulary\WordNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class WordController extends Controller
{
    public function __construct(
        private WordNormalizer $wordNormalizer,
        private DuplicateWordGuard $duplicateWordGuard,
        private XpCalculator $xpCalculator,
        private StreakService $streakService,
        private AchievementUnlocker $achievementUnlocker,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('user_id', $user->id)],
            'tag_id' => ['nullable', 'integer', Rule::exists('tags', 'id')->where('user_id', $user->id)],
            'learning_status' => ['nullable', Rule::enum(LearningStatus::class)],
            'is_favorite' => ['nullable', 'boolean'],
            'is_leech' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'string', Rule::in(['word', '-word', 'next_review_at', '-next_review_at', 'created_at', '-created_at'])],
            'per_page' => ['nullable', 'integer', Rule::in([15, 25, 50, 100])],
        ]);

        $query = Word::query()
            ->where('user_id', $user->id)
            ->with(['category:id,name,color,slug', 'tags:id,name,slug']);

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($builder) use ($search): void {
                $builder->where('word', 'like', '%'.$search.'%')
                    ->orWhere('meaning', 'like', '%'.$search.'%');
            });
        }

        if (! empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        if (! empty($validated['tag_id'])) {
            $query->whereHas('tags', fn ($builder) => $builder->where('tags.id', $validated['tag_id']));
        }

        if (! empty($validated['learning_status'])) {
            $query->where('learning_status', $validated['learning_status']);
        }

        if (array_key_exists('is_favorite', $validated) && $validated['is_favorite'] !== null) {
            $query->where('is_favorite', (bool) $validated['is_favorite']);
        }

        if (array_key_exists('is_leech', $validated) && $validated['is_leech'] !== null) {
            $query->where('is_leech', (bool) $validated['is_leech']);
        }

        $sort = $validated['sort'] ?? '-created_at';
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');
        $query->orderBy($column, $direction)->orderBy('id');

        $perPage = $validated['per_page'] ?? 25;

        $words = $query
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Word $word): array => $this->formatWord($word));

        return Inertia::render('vocabulary/index', [
            'words' => $words,
            'filters' => [
                'search' => $validated['search'] ?? null,
                'category_id' => $validated['category_id'] ?? null,
                'tag_id' => $validated['tag_id'] ?? null,
                'learning_status' => $validated['learning_status'] ?? null,
                'is_favorite' => $validated['is_favorite'] ?? null,
                'is_leech' => $validated['is_leech'] ?? null,
                'sort' => $sort,
                'per_page' => $perPage,
            ],
            'categories' => Category::query()
                ->where('user_id', $user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'color']),
            'tags' => Tag::query()
                ->where('user_id', $user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('vocabulary/create', [
            'categories' => Category::query()
                ->where('user_id', $user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'color']),
            'tags' => Tag::query()
                ->where('user_id', $user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function store(StoreWordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $this->duplicateWordGuard->assertUnique($user, $data['word']);

        $word = Word::query()->create([
            'user_id' => $user->id,
            'word' => trim($data['word']),
            'word_normalized' => $this->wordNormalizer->normalize($data['word']),
            'meaning' => trim($data['meaning']),
            'part_of_speech' => $data['part_of_speech'],
            'category_id' => $data['category_id'] ?? null,
            'examples' => $data['examples'] ?? null,
            'collocations' => $data['collocations'] ?? null,
            'personal_note' => $data['personal_note'] ?? null,
            'mnemonic' => $data['mnemonic'] ?? null,
            'synonyms' => $data['synonyms'] ?? null,
            'antonyms' => $data['antonyms'] ?? null,
            'pronunciation_url' => $data['pronunciation_url'] ?? null,
            'difficulty' => $data['difficulty'] ?? 3,
            'is_favorite' => $data['is_favorite'] ?? false,
            'learning_status' => $data['learning_status'] ?? LearningStatus::New,
        ]);

        if (isset($data['tag_ids'])) {
            $word->tags()->sync($data['tag_ids']);
        }

        $profile = $user->learningProfile ?? $user->learningProfile()->create();
        $xp = $this->xpCalculator->forWordAdded();
        $this->xpCalculator->apply($profile, $xp);

        $activity = $this->streakService->getOrCreateTodayActivity($user);
        $activity->words_added++;
        $activity->xp_earned += $xp;
        $activity->save();

        $this->streakService->recordActivity($user);
        $this->achievementUnlocker->evaluate($user);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Word added.')]);

        return to_route('vocabulary.index');
    }

    public function edit(Request $request, Word $vocabulary): Response
    {
        $this->authorize('update', $vocabulary);

        $vocabulary->load(['category:id,name,color,slug', 'tags:id,name,slug']);
        $user = $request->user();

        return Inertia::render('vocabulary/edit', [
            'word' => $this->formatWord($vocabulary),
            'categories' => Category::query()
                ->where('user_id', $user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'color']),
            'tags' => Tag::query()
                ->where('user_id', $user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function update(UpdateWordRequest $request, Word $vocabulary): RedirectResponse
    {
        $this->authorize('update', $vocabulary);

        $data = $request->validated();

        if (isset($data['word'])) {
            $this->duplicateWordGuard->assertUnique($request->user(), $data['word'], $vocabulary->id);
            $vocabulary->word = trim($data['word']);
            $vocabulary->word_normalized = $this->wordNormalizer->normalize($data['word']);
        }

        if (isset($data['meaning'])) {
            $vocabulary->meaning = trim($data['meaning']);
        }

        foreach ([
            'part_of_speech',
            'category_id',
            'examples',
            'collocations',
            'personal_note',
            'mnemonic',
            'synonyms',
            'antonyms',
            'pronunciation_url',
            'difficulty',
            'is_favorite',
            'learning_status',
        ] as $attribute) {
            if (array_key_exists($attribute, $data)) {
                $vocabulary->{$attribute} = $data[$attribute];
            }
        }

        $vocabulary->save();

        if (array_key_exists('tag_ids', $data)) {
            $vocabulary->tags()->sync($data['tag_ids'] ?? []);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Word updated.')]);

        return to_route('vocabulary.index');
    }

    public function destroy(Word $vocabulary): RedirectResponse
    {
        $this->authorize('delete', $vocabulary);

        $vocabulary->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Word deleted.')]);

        return to_route('vocabulary.index');
    }

    public function toggleFavorite(Word $word): RedirectResponse
    {
        $this->authorize('update', $word);

        $word->is_favorite = ! $word->is_favorite;
        $word->save();

        return back();
    }

    public function graduateLeech(Word $word): RedirectResponse
    {
        $this->authorize('update', $word);

        $word->is_leech = false;
        $word->lapse_count = 0;
        $word->correct_streak = max($word->correct_streak, 3);
        $word->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Leech graduated.')]);

        return back();
    }

    public function resetProgress(Word $word): RedirectResponse
    {
        $this->authorize('update', $word);

        $word->fill([
            'learning_status' => LearningStatus::New,
            'srs_stage' => 0,
            'next_review_at' => null,
            'ease_bucket' => 'medium',
            'lapse_count' => 0,
            'correct_streak' => 0,
            'is_leech' => false,
        ]);
        $word->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Progress reset.')]);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatWord(Word $word): array
    {
        return [
            'id' => $word->id,
            'word' => $word->word,
            'meaning' => $word->meaning,
            'part_of_speech' => $word->part_of_speech,
            'category' => $word->category?->only(['id', 'name', 'slug', 'color']),
            'tags' => $word->tags->map(fn (Tag $tag) => $tag->only(['id', 'name', 'slug']))->all(),
            'examples' => $word->examples,
            'collocations' => $word->collocations,
            'personal_note' => $word->personal_note,
            'mnemonic' => $word->mnemonic,
            'synonyms' => $word->synonyms,
            'antonyms' => $word->antonyms,
            'pronunciation_url' => $word->pronunciation_url,
            'difficulty' => $word->difficulty,
            'is_favorite' => $word->is_favorite,
            'learning_status' => $word->learning_status,
            'srs_stage' => $word->srs_stage,
            'next_review_at' => $word->next_review_at?->toIso8601String(),
            'ease_bucket' => $word->ease_bucket,
            'lapse_count' => $word->lapse_count,
            'correct_streak' => $word->correct_streak,
            'is_leech' => $word->is_leech,
            'created_at' => $word->created_at?->toIso8601String(),
            'updated_at' => $word->updated_at?->toIso8601String(),
        ];
    }
}
