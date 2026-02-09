@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold">{{ $quiz->title }}</h1>
            <p class="text-gray-600 mt-2">{{ $quiz->description }}</p>
        </div>
        <div>
            <a href="{{ route('quizzes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white p-6 rounded shadow mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Daftar Soal</h2>
                    @if(auth()->user()->role === 'guru' && auth()->id() === $quiz->user_id)
                        <a href="{{ route('questions.create', $quiz) }}" class="bg-green-500 text-white px-4 py-2 rounded">
                            Tambah Soal
                        </a>
                    @endif
                </div>

                <div class="space-y-4">
                    @forelse ($quiz->questions as $question)
                        <div class="border-l-4 border-blue-500 pl-4 py-3 bg-gray-50 rounded">
                            <p class="text-lg font-semibold mb-2">{{ $loop->iteration }}. {{ $question->question_text }}</p>
                            @if(auth()->user()->role === 'guru' && auth()->id() === $quiz->user_id)
                                <div class="flex gap-2 text-sm">
                                    <a href="{{ route('questions.edit', $question) }}" class="text-blue-500 hover:underline">Edit</a>
                                    <form action="{{ route('questions.destroy', $question) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Yakin?')">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500">Tidak ada soal dalam quiz ini</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow h-fit">
            <h3 class="text-xl font-bold mb-4">Informasi Quiz</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600">Guru</p>
                    <p class="font-semibold">{{ $quiz->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Total Soal</p>
                    <p class="font-semibold">{{ $quiz->questions->count() }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Dibuat pada</p>
                    <p class="font-semibold">{{ $quiz->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
