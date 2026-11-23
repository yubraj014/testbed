@csrf
<div class="mb-4">
    <label class="block font-medium mb-1">Title</label>
    <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}"
        class="w-full rounded border px-3 py-2">
    @error('title')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Body</label>
    <textarea name="body" rows="6"
        class="w-full rounded border px-3 py-2">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Publish at (leave empty for draft)</label>
    <input type="datetime-local" name="published_at"
        value="{{ old('published_at', isset($post) ? $post->published_at?->format('Y-m-d\TH:i') : '') }}"
        class="rounded border px-3 py-2">
    @error('published_at')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Image (max 2 MB)</label>
    @if (isset($post) && $post->image_path)
        <img src="{{ asset('storage/' . $post->image_path) }}" alt="" class="w-32 rounded mb-2">
    @endif
    <input type="file" name="image">
    @error('image')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<button class="rounded bg-blue-600 text-white px-4 py-2">Save</button>
<a href="{{ route('posts.index') }}" class="ml-2 text-gray-600">Cancel</a>