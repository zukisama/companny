@php($seo = collect(old('seo', $post->seo ?? [])))
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white border rounded p-4">
  <div class="space-y-3">
    <label class="block">
      <div class="text-sm font-medium">Title</div>
      <input name="title" class="w-full rounded border px-3 py-2" value="{{ old('title', $post->title) }}" required>
    </label>
    <label class="block">
      <div class="text-sm font-medium">Slug</div>
      <input name="slug" class="w-full rounded border px-3 py-2" value="{{ old('slug', $post->slug) }}">
    </label>
    <label class="block">
      <div class="text-sm font-medium">Status</div>
      <select name="status" class="w-full rounded border px-3 py-2">
        <option value="draft" @selected(old('status',$post->status)=='draft')>Draft</option>
        <option value="published" @selected(old('status',$post->status)=='published')>Published</option>
      </select>
    </label>
  </div>
  <div class="space-y-3">
    <label class="block">
      <div class="text-sm font-medium">Published At</div>
      <input type="datetime-local" name="published_at" class="w-full rounded border px-3 py-2"
             value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}">
    </label>
    <label class="block">
      <div class="text-sm font-medium">SEO Meta Title</div>
      <input name="seo[meta_title]" class="w-full rounded border px-3 py-2" value="{{ $seo['meta_title'] ?? '' }}">
    </label>
    <label class="block">
      <div class="text-sm font-medium">SEO Meta Description</div>
      <input name="seo[meta_desc]" class="w-full rounded border px-3 py-2" value="{{ $seo['meta_desc'] ?? '' }}">
    </label>
  </div>
  <div class="md:col-span-2">
    <label class="block">
      <div class="text-sm font-medium">Excerpt</div>
      <textarea name="excerpt" rows="3" class="w-full rounded border px-3 py-2">{{ old('excerpt', $post->excerpt) }}</textarea>
    </label>
  </div>
  <div class="md:col-span-2">
    <label class="block">
      <div class="text-sm font-medium mb-1">Content (HTML)</div>
      <textarea name="content" rows="12" class="w-full rounded border px-3 py-2">{{ old('content', $post->content) }}</textarea>
    </label>
  </div>
  <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
    <label class="block">
      <div class="text-sm font-medium">Categories</div>
      <select name="categories[]" multiple class="w-full rounded border px-3 py-2 h-40">
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(collect(old('categories',$post->categories->pluck('id')->all()))->contains($c->id))>{{ $c->name }}</option>
        @endforeach
      </select>
    </label>
    <label class="block">
      <div class="text-sm font-medium">Tags</div>
      <select name="tags[]" multiple class="w-full rounded border px-3 py-2 h-40">
        @foreach($tags as $t)
          <option value="{{ $t->id }}" @selected(collect(old('tags',$post->tags->pluck('id')->all()))->contains($t->id))>{{ $t->name }}</option>
        @endforeach
      </select>
    </label>
  </div>
</div>
