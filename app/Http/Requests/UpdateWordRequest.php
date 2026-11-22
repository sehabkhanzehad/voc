<?php

namespace App\Http\Requests;

use App\Enums\LearningStatus;
use App\Enums\PartOfSpeech;
use App\Models\Word;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWordRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Word|null $word */
        $word = $this->route('vocabulary') ?? $this->route('word');

        return $word instanceof Word
            && $this->user() !== null
            && $word->user_id === $this->user()->id;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'word' => ['sometimes', 'required', 'string', 'max:255'],
            'meaning' => ['sometimes', 'required', 'string', 'max:5000'],
            'part_of_speech' => ['sometimes', 'required', Rule::enum(PartOfSpeech::class)],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', $userId)),
            ],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => [
                'integer',
                Rule::exists('tags', 'id')->where(fn ($query) => $query->where('user_id', $userId)),
            ],
            'examples' => ['nullable', 'array', 'max:10'],
            'examples.*' => ['string', 'max:500'],
            'collocations' => ['nullable', 'string', 'max:2000'],
            'personal_note' => ['nullable', 'string', 'max:2000'],
            'mnemonic' => ['nullable', 'string', 'max:2000'],
            'synonyms' => ['nullable', 'array', 'max:20'],
            'synonyms.*' => ['string', 'max:255'],
            'antonyms' => ['nullable', 'array', 'max:20'],
            'antonyms.*' => ['string', 'max:255'],
            'pronunciation_url' => ['nullable', 'url', 'max:2048'],
            'difficulty' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_favorite' => ['nullable', 'boolean'],
            'learning_status' => ['nullable', Rule::enum(LearningStatus::class)],
        ];
    }
}
