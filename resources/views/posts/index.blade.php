<x-app-layout>
    <h1>All posts</h1>
    <a href="{{ route('posts.create') }}">Create posts</a>
    <!-- <a href="/posts/create">Create post</a> -->
    <ul>
        @foreach($posts as $post)
            <li>
                <h2>Title: {{ $post->title }}</h2>
                <p>Content: {{ $post->content }}</p>
                <div>
                    <a href="{{ route('posts.show', $post->id) }}">Show</a>
                    <a href="{{ route('posts.edit', $post->id) }}">Edit</a>
                    <!-- <a href="{{ route('posts.destroy', $post->id) }}">Delete</a> -->

                        <form action="/posts/{{ $post->id }}/destroy" method="post">
                                @csrf
                                @method('DELETE')
                                <button>Delete</button>
                        </form>
                </div>
            </li>
        @endforeach
    </ul>
</x-app-layout>
