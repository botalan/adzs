<x-app-layout>
    <h1>Create contact</h1>

    <form action="{{ route('contact.store') }}" method="post">
        @csrf
        <label for="name">Name: </label>
        <input type="text" id="name" name="name">

        <label for="email">E-mail: </label>
        <input type="email" id="email" name="email">

        <input type="submit" value="Create">
    </form>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</x-app-layout>