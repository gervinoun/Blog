@extends('layouts.main')

@section('title', e($post->title))

@section('content')
    <article class="max-w-3xl space-y-4">
        <h1 class="break-words text-3xl font-bold">{{ $post->title }}</h1>
        <p class="whitespace-pre-wrap break-words">{{ $post->body }}</p>
        <div class="flex flex-wrap gap-2">
            <a class="btn btn-primary" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
            <a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">Tagasi</a>
        </div>
    </article>
@endsection
