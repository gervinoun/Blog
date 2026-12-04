@extends('layouts.main')

@section('title', 'Uus postitus')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">Uus postitus</h1>
    <form method="POST" action="{{ route('admin.posts.store') }}" class="max-w-3xl space-y-4">
        @csrf
        @include('admin.posts._form')
    </form>
@endsection
