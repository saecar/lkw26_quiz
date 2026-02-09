<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    /**
     * Determine if the user can update the quiz.
     */
    public function update(User $user, Quiz $quiz): bool
    {
        return $user->id === $quiz->user_id && $user->role === 'guru';
    }

    /**
     * Determine if the user can delete the quiz.
     */
    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->id === $quiz->user_id && $user->role === 'guru';
    }

    /**
     * Determine if the user can create a quiz.
     */
    public function create(User $user): bool
    {
        return $user->role === 'guru';
    }
}
