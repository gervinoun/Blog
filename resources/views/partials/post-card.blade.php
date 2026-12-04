<article class="card bg-base-200 shadow-sm">
    <div class="card-body">
        <h2 class="card-title break-all">{{ $post->title }}</h2>
        <p>{{ Str::limit($post->body, 150) }}</p>
        <div class="card-actions justify-end">
            <a class="btn btn-primary" href="{{ route('posts.show', $post) }}">Loe edasi</a>
        </div>
    </div>
</article>
