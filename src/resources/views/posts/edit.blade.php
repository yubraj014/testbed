@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit post</h1>
    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data"
        class="bg-white rounded shadow p-6">
        @method('PUT')
        @include('posts._form')
    </form>
@endsection