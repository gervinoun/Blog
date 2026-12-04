<div>
    <label class="mb-1 block font-medium" for="title">Pealkiri</label>
    <input id="title" name="title" type="text" maxlength="255" required
        @class(['input w-full', 'input-error' => $errors->has('title')])
        value="{{ old('title', $post->title ?? '') }}"
        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
    @error('title')
        <p id="title-error" class="mt-1 text-sm text-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="mb-1 block font-medium" for="body">Sisu</label>
    <textarea id="body" name="body" rows="10" required
        @class(['textarea w-full', 'textarea-error' => $errors->has('body')])
        @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
        <p id="body-error" class="mt-1 text-sm text-error">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-wrap gap-2">
    <button type="submit" class="btn btn-primary">Salvesta</button>
    <a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">Tagasi</a>
</div>
