<?php

namespace App\Services\Srs;

use App\Models\User;
use App\Models\Word;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class DueWordsQuery
{
    /**
     * @return Builder<Word>
     */
    public function forUser(User $user): Builder
    {
        return Word::query()
            ->where('user_id', $user->id)
            ->where(function (Builder $query): void {
                $query->whereNull('next_review_at')
                    ->orWhere('next_review_at', '<=', Carbon::now());
            })
            ->orderByRaw('next_review_at IS NULL DESC')
            ->orderBy('next_review_at')
            ->orderBy('id');
    }

    /**
     * @return Collection<int, Word>
     */
    public function get(User $user, ?int $limit = null): Collection
    {
        $query = $this->forUser($user);

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function count(User $user): int
    {
        return $this->forUser($user)->count();
    }
}
