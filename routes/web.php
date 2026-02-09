<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Login Routes
Route::get('/register', [LoginController::class, 'registerform'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.post');
Route::get('/login', [LoginController::class, 'loginform'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Superadmin Routes - User Management
    Route::middleware(['role:superadmin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Guru Routes - Quiz and Question Management
    Route::middleware(['role:guru'])->group(function () {
        Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
        Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
        Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
        Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
        Route::get('/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
        Route::get('/quizzes/{quiz}/show', [QuizController::class, 'show'])->name('quizzes.show');
        
        // Questions
        Route::get('/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
        Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
        Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
        Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
        
        // View Student Answers
        Route::get('/quizzes/{quiz}/answers', [AnswerController::class, 'viewAnswers'])->name('answers.view');
    });

    // Siswa Routes - Quiz Taking
    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/quizzes/{quiz}/take', [QuizController::class, 'take'])->name('quizzes.take');
        Route::post('/questions/{question}/answers', [AnswerController::class, 'store'])->name('answers.store');
    });

    // All Authenticated Users - View Quiz List
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
});