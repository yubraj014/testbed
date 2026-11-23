<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library') - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow">
        <div class="max-w-4xl mx-auto px-4 py-3 flex justify-between">
            <a href="{{ route('posts.index') }}" class="font-bold">Library</a>
            <a href="{{ route('posts.create') }}" class="text-blue-600">+ New post</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>

</html>