@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('quizzes.show', $quiz) }}" class="text-blue-500 hover:underline">← Kembali ke Detail Quiz</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Tambah Soal Essay</h1>

    <div class="bg-white p-6 rounded shadow max-w-2xl">
        <h2 class="text-xl font-bold mb-4">{{ $quiz->title }}</h2>

        <form action="{{ route('questions.store', $quiz) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Teks Soal</label>
                <textarea name="question_text" 
                          rows="6" 
                          class="w-full px-3 py-2 border border-gray-300 rounded @error('question_text') border-red-500 @enderror"
                          placeholder="Masukkan pertanyaan/soal essay di sini..."
                          required></textarea>
                @error('question_text')<span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Tambah Soal
                </button>
                <a href="{{ route('quizzes.show', $quiz) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
