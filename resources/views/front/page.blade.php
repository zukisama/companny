@extends('layouts.app')

@section('content')
  <section class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-6">{{ $page->title }}</h1>
    <article class="prose max-w-none">
      {!! $page->content !!}
    </article>
  </section>
@endsection
