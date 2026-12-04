@extends('layouts.main')

@section('title', 'Muuda postitust')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">Muuda postitust</h1>
    <form method="POST" action="{{ route('admin.posts.update', $post) }}" class="max-w-3xl space-y-4">
        @csrf
        @method('PUT')
        @include('admin.posts._form')
    </form>
@endsection
