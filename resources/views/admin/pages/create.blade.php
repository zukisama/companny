@extends('admin.layout')
@section('header','Create Page')
@section('content')
  <form method="post" action="{{ route('admin.pages.store') }}" class="space-y-4">
    @csrf
    @include('admin.pages.form', ['page' => new \App\Models\Page()])
    <button class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
  </form>
@endsection
