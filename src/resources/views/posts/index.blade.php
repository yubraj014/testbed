@extends('layouts.app')
@section('title', 'Posts')

@section('content')
    <form method="GET" action="{{ route('posts.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title..."
            class="flex-1 rounded border px-3 py-2">
        <button class="rounded bg-blue-600 text-white px-4 py-2">Search</button>
    </form>

    @forelse ($posts as $post)
        <article class="bg-white rounded shadow p-4 mb-3 flex gap-4">
            @if ($post->image_path)
                <img src="{{ asset('storage/' . $post->image_path) }}" alt="" class="w-24 h-24 object-cover rounded">
            @endif
            <div class="flex-1">
                <h2 class="text-lg font-semibold">
                    <a href="{{ route('posts.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
                </h2>
                <p class="text-sm text-gray-500">
                    {{ $post->published_at ? 'Published ' . $post->published_at->diffForHumans() : 'Draft' }}
                </p>
                <p class="mt-1 text-gray-700">{{ Str::limit($post->body, 120) }}</p>
            </div>
        </article>
    @empty
        <p class="text-gray-500">No posts found.</p>
    @endforelse

    <div class="mt-4">{{ $posts->links() }}</div>
@endsection