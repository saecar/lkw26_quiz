@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('quizzes.index') }}" class="text-blue-500 hover:underline">← Kembali ke Daftar Quiz</a>
    </div>

    <h1 class="text-3xl font-bold mb-2">Jawaban Siswa</h1>
    <p class="text-gray-600 mb-6">Quiz: <strong>{{ $quiz->title }}</strong></p>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ $message }}
        </div>
    @endif

    <div class="space-y-6">
        @forelse ($answers as $userId => $userAnswers)
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-xl font-bold mb-4">{{ $userAnswers->first()->user->name }}</h3>
                <p class="text-sm text-gray-500 mb-4">Email: {{ $userAnswers->first()->user->email }}</p>

                <div class="space-y-4">
                    @foreach ($userAnswers as $answer)
                        <div class="border-l-4 border-blue-500 pl-4 py-3 bg-gray-50 rounded">
                            <p class="font-semibold text-gray-700 mb-2">
                                Soal: {{ $answer->question->question_text }}
                            </p>
                            <div class="bg-white p-3 border border-gray-300 rounded">
                                <p class="text-gray-800">{{ $answer->answer_text }}</p>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                Dijawab: {{ $answer->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                Belum ada jawaban dari siswa.
            </div>
        @endforelse
    </div>
</div>
@endsection
