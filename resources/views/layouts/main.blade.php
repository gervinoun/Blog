<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="cyberpunk">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Blog'))</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-base-100 font-sans text-base-content antialiased">
        @include('partials.nav')

        <main class="container mx-auto max-w-7xl px-4 py-8">
            @if (session('status'))
                <div class="alert alert-success mb-6" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </body>
</html>
