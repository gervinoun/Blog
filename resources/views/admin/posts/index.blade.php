@extends('layouts.main')

@section('title', 'Postituste haldus')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Postituste haldus</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Uus postitus</a>
    </div>

    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Pealkiri</th>
                    <th scope="col">Loodud</th>
                    <th scope="col">Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td class="break-words">{{ $post->title }}</td>
                        <td class="whitespace-nowrap">{{ $post->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a class="btn btn-sm" href="{{ route('admin.posts.show', $post) }}">Vaata</a>
                                <a class="btn btn-sm" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Kustutan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-error btn-sm">Kustuta</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Postitusi veel pole.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
@endsection
