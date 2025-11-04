@extends('admin.layout')
@section('header','Edit Post')
@section('content')
  <form method="post" action="{{ route('admin.posts.update',$post) }}" class="space-y-4">
    @csrf @method('put')
    @include('admin.posts.form',['post'=>$post])
    <div class="flex gap-2">
      <button class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
      <a class="px-4 py-2 rounded border" href="/blog/{{ $post->slug }}" target="_blank">View</a>
    </div>
  </form>
@endsection
