@extends('layouts.app')
@section('title', 'Posts')
@section('content')
    <article class="bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
        <p class="text-sm text-gray-500 mb-4">
            {{ $post->published_at ? 'Published ' . $post->published_at->format('d M Y H:i') : 'Draft' }}
        </p>

        @if ($post->image_path)
            <img src="{{ asset('storage/' . $post->image_path) }}" alt="" class="w-full max-w-md rounded mb-4">
        @endif

        <div class="whitespace-pre-line">{{ $post->body }}</div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('posts.edit', $post) }}" class="rounded bg-yellow-500 text-white px-4 py-2">Edit</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                @csrf
                @method('DELETE')
                <button class="rounded bg-red-600 text-white px-4 py-2">Delete</button>
            </form>
        </div>
    </article>
@endsection