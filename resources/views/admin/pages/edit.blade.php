@extends('admin.layout')
@section('header','Edit Page')
@section('content')
  <form method="post" action="{{ route('admin.pages.update',$page) }}" class="space-y-4">
    @csrf @method('put')
    @include('admin.pages.form',['page'=>$page])
    <div class="flex gap-2">
      <button class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
      <a class="px-4 py-2 rounded border" href="/{{ $page->slug }}" target="_blank">View</a>
    </div>
  </form>
@endsection
