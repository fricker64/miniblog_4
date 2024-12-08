<div class="bg-dark py-8">
    <!-- Display posts in a grid layout -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $post)
            <div class="post-item bg-white p-4 rounded-lg shadow-lg hover:shadow-2xl transition duration-300">
                <h3 class="font-semibold text-xl text-gray-800">{{ $post->title }}</h3>
                <p class="text-sm text-gray-700 mt-2">{{ Str::limit($post->body, 150) }}</p>
                <p class="text-sm text-gray-500 mt-2">By: 
                    <a href="{{ route('user.dashboard', $post->user->id) }}" class="text-blue-500 hover:underline">
                        {{ $post->user->name }}
                    </a>
                </p>

                <img src="{{ $post->photo_path ? asset('storage/' . $post->photo_path) : 'https://via.placeholder.com/600x400' }}" alt="Post Image" class="w-full h-auto mt-4 rounded-lg shadow-sm">

                <a href="{{ route('posts.show', $post->id) }}" class="text-blue-500 hover:underline mt-4 block">Read More</a>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6 text-center">
        {{ $posts->links() }}
    </div>
</div>

