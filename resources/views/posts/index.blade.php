<x-layout>

    <h1 class="title">Tourist Destinations New Zealand</h1>

    <!-- <h3 class="title">Latest Posts</h3>-->
    <div class="grid grid-cols-2 gap-6">
        @foreach ($posts as $post)
            <x-postcard :post="$post" />
        @endforeach
    </div>
    <div>
        {{ $posts->links() }}
    </div>



</x-layout>
-
