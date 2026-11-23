@extends('layouts.app')
@section('title', 'New post')

@section('content')
    <h1 class="text-2xl font-bold mb-4">New post</h1>
    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data"
        class="bg-white rounded shadow p-6">
        @include('posts._form')
    </form>
@endsection