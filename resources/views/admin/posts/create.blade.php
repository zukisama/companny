@extends('admin.layout')
@section('header','Create Post')
@section('content')
  <form method="post" action="{{ route('admin.posts.store') }}" class="space-y-4">
    @csrf
    @include('admin.posts.form', ['post' => new \App\Models\Post()])
    <button class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
  </form>
@endsection
