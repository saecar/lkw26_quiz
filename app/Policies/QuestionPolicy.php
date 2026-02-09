<?php

namespace App\Policies;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;

class QuestionPolicy
{
    /**
     * Determine if the user can create a question.
     */
    public function create(User $user, Question $question, Quiz $quiz): bool
    {
        return $user->id === $quiz->user_id && $user->role === 'guru';
    }

    /**
     * Determine if the user can update the question.
     */
    public function update(User $user, Question $question): bool
    {
        return $user->id === $question->quiz->user_id && $user->role === 'guru';
    }

    /**
     * Determine if the user can delete the question.
     */
    public function delete(User $user, Question $question): bool
    {
        return $user->id === $question->quiz->user_id && $user->role === 'guru';
    }
}
