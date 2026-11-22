<?php

use App\Models\User;
use App\Models\UserLearningProfile;
use App\Models\Word;
use App\Services\Vocabulary\WordNormalizer;

test('duplicate words are rejected for the same user', function () {
    $user = User::factory()->create();
    UserLearningProfile::factory()->create(['user_id' => $user->id]);

    $normalizer = app(WordNormalizer::class);

    Word::factory()->create([
        'user_id' => $user->id,
        'word' => 'Ephemeral',
        'word_normalized' => $normalizer->normalize('Ephemeral'),
        'meaning' => 'Lasting a short time',
    ]);

    $response = $this->actingAs($user)->post(route('vocabulary.store'), [
        'word' => '  ephemeral ',
        'meaning' => 'Fleeting',
        'part_of_speech' => 'adjective',
        'difficulty' => 3,
    ]);

    $response->assertSessionHasErrors('word');
});
