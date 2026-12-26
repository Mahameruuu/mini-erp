<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    @auth
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" class="font-semibold">{{ config('app.name') }}</a>
                    <a href="{{ route('dashboard') }}"
                        class="text-sm {{ request()->routeIs('dashboard') ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-gray-900' }}">Dashboard</a>
                    <a href="{{ route('tasks.index') }}"
                        class="text-sm {{ request()->routeIs('tasks.*') ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-gray-900' }}">Tugas</a>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main>
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 pt-6">
                <div class="rounded-md bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
