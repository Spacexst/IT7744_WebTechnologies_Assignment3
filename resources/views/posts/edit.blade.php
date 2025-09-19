<x-layout>
    <a href="{{ route('dashboard') }}" class="block mb-2 text-xs text-blue-500">&larr; Go back to your dashboard</a>

    {{-- edit post form --}}
    <div class="card">
        <h2 class="font-bold mb-4">Update your post</h2>
        <form action="{{ route('posts.update', $post) }}" method="post">
            @csrf
            @method('PUT')

            {{-- post title --}}
            <div class="mb-4">
                <label for="title">Post title</label>
                <input type="text" name="title" value = "{{ $post->title }}"
                    class="input
                         @error('title') ring-red-500 @enderror">

                @error('title')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>
            {{-- post body --}}
            <div class="mb-4">
                <label for="body">Post Content</label>
                <textarea name="body" rows="5"
                    class="input
               
                 @error('body') ring-red-500 @enderror">{{ $post->body }}</textarea>

                @error('body')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            {{-- submit button --}}
            <button class="btn">Update</button>
        </form>
    </div>

</x-layout>
