@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Edit User</h1>

    <div class="bg-white p-6 rounded shadow">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nama</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" required>
                @error('name')<span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('email') border-red-500 @enderror" required>
                @error('email')<span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Role</label>
                <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded @error('role') border-red-500 @enderror" required>
                    <option value="">Pilih Role</option>
                    <option value="superadmin" @selected($user->role === 'superadmin')>Superadmin</option>
                    <option value="guru" @selected($user->role === 'guru')>Guru</option>
                    <option value="siswa" @selected($user->role === 'siswa')>Siswa</option>
                </select>
                @error('role')<span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Simpan
                </button>
                <a href="{{ route('users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
