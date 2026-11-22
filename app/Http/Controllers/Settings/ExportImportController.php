<?php

namespace App\Http\Controllers\Settings;

use App\Enums\LearningStatus;
use App\Enums\PartOfSpeech;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Word;
use App\Services\Vocabulary\DuplicateWordGuard;
use App\Services\Vocabulary\WordNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class ExportImportController extends Controller
{
    public function __construct(
        private WordNormalizer $wordNormalizer,
        private DuplicateWordGuard $duplicateWordGuard,
    ) {}

    public function export(Request $request): Response
    {
        $validated = $request->validate([
            'format' => ['nullable', 'string', Rule::in(['csv', 'anki'])],
        ]);

        $format = $validated['format'] ?? 'csv';

        $words = Word::query()
            ->where('user_id', $request->user()->id)
            ->with(['category:id,name', 'tags:id,name'])
            ->orderBy('word')
            ->get();

        $filename = 'vocabulary-'.Carbon::today()->toDateString().'.'.($format === 'anki' ? 'txt' : 'csv');

        if ($format === 'anki') {
            $lines = $words->map(
                fn (Word $word): string => $word->word."\t".$word->meaning,
            );

            return response($lines->implode("\n"), 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]);
        }

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, [
            'word',
            'meaning',
            'part_of_speech',
            'category',
            'tags',
            'learning_status',
            'examples',
        ]);

        foreach ($words as $word) {
            fputcsv($handle, [
                $word->word,
                $word->meaning,
                $word->part_of_speech->value ?? (string) $word->part_of_speech,
                $word->category?->name,
                $word->tags->pluck('name')->implode('|'),
                $word->learning_status->value ?? (string) $word->learning_status,
                is_array($word->examples) ? implode(' | ', $word->examples) : '',
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'format' => ['required', 'string', Rule::in(['csv', 'anki'])],
            'file' => ['required', 'file', 'max:5120'],
        ]);

        $user = $request->user();
        $content = $request->file('file')->get();
        $rows = preg_split('/\r\n|\r|\n/', (string) $content) ?: [];

        $imported = 0;
        $skipped = 0;

        if ($validated['format'] === 'anki') {
            foreach ($rows as $line) {
                $line = trim($line);

                if ($line === '' || Str::startsWith($line, '#')) {
                    continue;
                }

                $parts = preg_split('/\t|;/', $line, 2) ?: [];

                if (count($parts) < 2) {
                    $skipped++;

                    continue;
                }

                [$front, $back] = array_map('trim', $parts);

                if ($this->importWord($user, $front, $back, PartOfSpeech::Other)) {
                    $imported++;
                } else {
                    $skipped++;
                }
            }
        } else {
            $handle = fopen('php://memory', 'r+');
            fwrite($handle, $content);
            rewind($handle);

            $headers = fgetcsv($handle);

            if ($headers === false) {
                throw ValidationException::withMessages([
                    'file' => 'The CSV file is empty.',
                ]);
            }

            while (($row = fgetcsv($handle)) !== false) {
                if ($row === [null] || count(array_filter($row, fn ($cell) => $cell !== null && $cell !== '')) === 0) {
                    continue;
                }

                $data = array_pad($row, 7, null);
                $partOfSpeech = PartOfSpeech::tryFrom((string) ($data[2] ?? '')) ?? PartOfSpeech::Other;

                if ($this->importWord($user, (string) $data[0], (string) $data[1], $partOfSpeech)) {
                    $imported++;
                } else {
                    $skipped++;
                }
            }

            fclose($handle);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Import finished. Added :imported, skipped :skipped.', [
                'imported' => $imported,
                'skipped' => $skipped,
            ]),
        ]);

        return back();
    }

    private function importWord(User $user, string $word, string $meaning, PartOfSpeech $partOfSpeech): bool
    {
        $word = trim($word);
        $meaning = trim($meaning);

        if ($word === '' || $meaning === '') {
            return false;
        }

        if ($this->duplicateWordGuard->exists($user, $word)) {
            return false;
        }

        Word::query()->create([
            'user_id' => $user->id,
            'word' => $word,
            'word_normalized' => $this->wordNormalizer->normalize($word),
            'meaning' => $meaning,
            'part_of_speech' => $partOfSpeech,
            'learning_status' => LearningStatus::New,
        ]);

        return true;
    }
}
