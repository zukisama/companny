@php($seo = collect(old('seo', $page->seo ?? [])))
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white border rounded p-4">
  <div class="space-y-3">
    <label class="block">
      <div class="text-sm font-medium">Title</div>
      <input name="title" class="w-full rounded border px-3 py-2" value="{{ old('title', $page->title) }}" required>
      @error('title')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    </label>
    <label class="block">
      <div class="text-sm font-medium">Slug</div>
      <input name="slug" class="w-full rounded border px-3 py-2" value="{{ old('slug', $page->slug) }}">
      @error('slug')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    </label>
    <label class="block">
      <div class="text-sm font-medium">Status</div>
      <select name="status" class="w-full rounded border px-3 py-2">
        <option value="draft" @selected(old('status',$page->status)=='draft')>Draft</option>
        <option value="published" @selected(old('status',$page->status)=='published')>Published</option>
      </select>
    </label>
  </div>
  <div class="space-y-3">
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
      <div class="text-sm font-medium mb-1">Content (HTML)</div>
      <textarea name="content" rows="12" class="w-full rounded border px-3 py-2">{{ old('content', $page->content) }}</textarea>
    </label>
  </div>
</div>
