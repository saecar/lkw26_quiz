@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Edit Quiz</h1>

    <div class="bg-white p-6 rounded shadow max-w-2xl">
        <form action="{{ route('quizzes.update', $quiz) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Judul Quiz</label>
                <input type="text" name="title" value="{{ $quiz->title }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('title') border-red-500 @enderror" required>
                @error('title')<span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded @error('description') border-red-500 @enderror">{{ $quiz->description }}</textarea>
                @error('description')<span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Simpan Perubahan
                </button>
                <a href="{{ route('quizzes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
