<x-app-layout>
    <a href="/posts">All posts</a>
    <h1>Title: {{ $post->title }}</h1>
    <p>Content: {{ $post->content }}</p>
    <form action="{{ route('posts.status', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

            <label for="status">Status:</label>
            <select name="status" id="status">
                <optgroup label= "Select group: ">
                    <option value="draft">draft</option>
                    <option value="published">published</option>
                    <option value="archived">archived</option>
                </optgroup>
            </select>
        <input type="submit" value="Submit">
    </form>
</x-app-layout>
