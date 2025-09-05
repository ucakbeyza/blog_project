@extends('layouts.blog')

@section('content')
<main class="container mx-auto mt-6 flex justify-center">
    <!-- Blog Article Section -->
    <section class="w-3/5 bg-white p-6 shadow-md rounded-lg">
        <h1 class="text-2xl font-bold mb-4">{{ $post->title }}</h1>
        
        @if($post->image)
            @if(str_starts_with($post->image, 'image/placeholder/'))
                <!-- Default placeholder görsel -->
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="w-full object-cover rounded mb-4">
            @else
                <!-- Yüklenen görsel -->
                <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full object-cover rounded mb-4">
            @endif
        @else
            <!-- Fallback placeholder -->
            <img src="{{ asset('images/placeholder-800x400.png') }}" alt="Post Image" class="w-full object-cover rounded mb-4">
        @endif
        
        <p class="text-gray-600 mb-4">Published on <span class="font-semibold">{{ $post->created_at->format('F j, Y') }}</span></p>
        <div class="text-gray-800 space-y-4">
            <p>{{ $post->content }}</p>
        </div>
    </section>
</main>
@endsection