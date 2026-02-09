@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Daftar Quiz</h1>
        @if(auth()->user()->role === 'guru')
            <a href="{{ route('quizzes.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                Buat Quiz Baru
            </a>
        @endif
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ $message }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($quizzes as $quiz)
            <div class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                <h3 class="text-xl font-bold mb-2">{{ $quiz->title }}</h3>
                <p class="text-gray-600 mb-2">{{ $quiz->description }}</p>
                <p class="text-sm text-gray-500 mb-3">
                    <strong>Guru:</strong> {{ $quiz->user->name }}
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    <strong>Soal:</strong> {{ $quiz->questions->count() }}
                </p>

                <div class="flex gap-2">
                    @if(auth()->user()->role === 'guru' && auth()->id() === $quiz->user_id)
                        <a href="{{ route('quizzes.show', $quiz) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                            Lihat Detail
                        </a>
                        <a href="{{ route('quizzes.edit', $quiz) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                            Edit
                        </a>
                        <a href="{{ route('answers.view', $quiz) }}" class="bg-purple-500 text-white px-3 py-1 rounded text-sm">
                            Jawaban
                        </a>
                        <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm" onclick="return confirm('Yakin?')">
                                Hapus
                            </button>
                        </form>
                    @elseif(auth()->user()->role === 'siswa')
                        <a href="{{ route('quizzes.take', $quiz) }}" class="bg-green-500 text-white px-3 py-1 rounded text-sm">
                            Kerjakan
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                Tidak ada quiz tersedia
            </div>
        @endforelse
    </div>
</div>
@endsection
