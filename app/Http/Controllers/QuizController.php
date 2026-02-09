<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function take(Quiz $quiz)
    {
        return view('quiz.take', ['quiz' => $quiz]);
    }

    public function index()
    {
        $quizzes = Quiz::with('user', 'questions')->get();
        return view('quiz.list', ['quizzes' => $quizzes]);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('quiz.take');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quiz $quiz)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        //
    }
}
