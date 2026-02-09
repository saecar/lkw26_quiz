<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Quiz $quiz)
    {
        // $this->authorize('create', [Question::class, $quiz]);
        return view('questions.create', compact('quiz'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Quiz $quiz)
    {
        // $this->authorize('create', [Question::class, $quiz]);

        $validated = $request->validate([
            'question_text' => 'required|string',
        ]);

        $validated['quiz_id'] = $quiz->id;
        Question::create($validated);

        return redirect()->route('quizzes.show', $quiz)->with('success', 'Soal berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        // $this->authorize('update', $question);
        return view('questions.edit', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        // $this->authorize('update', $question);

        $validated = $request->validate([
            'question_text' => 'required|string',
        ]);

        $question->update($validated);

        return redirect()->route('quizzes.show', $question->quiz)->with('success', 'Soal berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        // $this->authorize('delete', $question);
        $quiz = $question->quiz;
        $question->delete();
        return redirect()->route('quizzes.show', $quiz)->with('success', 'Soal berhasil dihapus');
    }
}
