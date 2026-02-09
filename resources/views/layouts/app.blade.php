<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz LMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-xl font-bold">
                <a href="/">Quiz LMS</a>
            </div>
            
            @if(auth()->check())
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <span class="text-sm">
                            {{ auth()->user()->name }} 
                            <span class="bg-blue-700 px-2 py-1 rounded text-xs ml-2">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </span>
                    </div>
                    
                    @if(auth()->user()->role === 'superadmin')
                        <a href="{{ route('users.index') }}" class="hover:text-blue-200">
                            Kelola User
                        </a>
                    @endif

                    @if(auth()->user()->role === 'guru' || auth()->user()->role === 'superadmin')
                        <a href="{{ route('quizzes.index') }}" class="hover:text-blue-200">
                            Quiz Saya
                        </a>
                    @else
                        <a href="{{ route('quizzes.index') }}" class="hover:text-blue-200">
                            Daftar Quiz
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-200">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="flex gap-4">
                    <a href="{{ route('login') }}" class="hover:text-blue-200">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-blue-200">Register</a>
                </div>
            @endif
        </div>
    </nav>

    <main class="py-4">
        @if ($errors->any())
            <div class="container mx-auto px-4 mb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <strong>Ada kesalahan:</strong>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center p-4 mt-8">
        <p>&copy; 2026 Quiz LMS. All rights reserved.</p>
    </footer>
</body>
</html>
