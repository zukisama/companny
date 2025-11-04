@extends('admin.layout')
@section('header','Settings')

@section('content')
  <form method="post" action="{{ route('admin.settings.update') }}" class="space-y-4">
    @csrf
    <div class="bg-white border rounded p-4 space-y-3">
      <div class="grid md:grid-cols-3 gap-4">
        @php
          $pairs = $settings->map(fn($s) => ['key'=>$s->key, 'value'=>is_array($s->value)? json_encode($s->value):($s->value ?? '')]);
        @endphp

        <label class="block md:col-span-1">
          <div class="text-sm font-medium">Site title (key: site.title)</div>
          <input name="items[0][key]" class="hidden" value="site.title">
          <input name="items[0][value]" class="w-full rounded border px-3 py-2" value="{{ optional($settings->firstWhere('key','site.title'))->value }}">
        </label>

        <label class="block md:col-span-1">
          <div class="text-sm font-medium">Site tagline (key: site.tagline)</div>
          <input name="items[1][key]" class="hidden" value="site.tagline">
          <input name="items[1][value]" class="w-full rounded border px-3 py-2" value="{{ optional($settings->firstWhere('key','site.tagline'))->value }}">
        </label>

        <label class="block md:col-span-1">
          <div class="text-sm font-medium">Homepage slug (key: site.home_slug)</div>
          <input name="items[2][key]" class="hidden" value="site.home_slug">
          <input name="items[2][value]" class="w-full rounded border px-3 py-2" value="{{ optional($settings->firstWhere('key','site.home_slug'))->value ?? 'home' }}">
        </label>
      </div>
    </div>
    <button class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
  </form>
@endsection
