<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
    /**
     * Store student answer in storage.
     */
    public function store(Request $request, Question $question)
    {
        $validated = $request->validate([
            'answer_text' => 'required|string',
        ]);

        // Check if student already answered this question
        $existingAnswer = Answer::where('question_id', $question->id)
            ->where('user_id', Auth::user()->id)
            ->first();

        if ($existingAnswer) {
            $existingAnswer->update($validated);
            return back()->with('success', 'Jawaban berhasil diperbarui');
        }

        $validated['question_id'] = $question->id;
        $validated['user_id'] = Auth::user()->id;
        Answer::create($validated);

        return back()->with('success', 'Jawaban berhasil disimpan');
    }

    /**
     * View student answers for a quiz
     */
    public function viewAnswers($quizId)
    {
        // Only guru can view answers
        if (Auth::user()->role !== 'guru') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $quiz = \App\Models\Quiz::findOrFail($quizId);
        
        // Check if the quiz belongs to the current guru
        if ($quiz->user_id !== Auth::user()->id) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $answers = Answer::with('user', 'question')
            ->whereHas('question', function ($q) use ($quizId) {
                $q->where('quiz_id', $quizId);
            })
            ->get()
            ->groupBy('user_id');

        return view('answers.view-answers', compact('quiz', 'answers'));
    }
}
