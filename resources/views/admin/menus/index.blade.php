@extends('admin.layout')
@section('header','Menus')

@section('content')
  <div class="flex justify-between mb-4">
    <form method="post" action="{{ route('admin.menus.store') }}" class="flex gap-2">@csrf
      <input name="name" class="rounded border px-3 py-2" placeholder="Menu name" required>
      <button class="px-3 py-2 rounded bg-blue-600 text-white">Create</button>
    </form>
  </div>

  <div class="grid md:grid-cols-2 gap-6">
    @foreach($menus as $m)
      <div class="bg-white border rounded p-4">
        <div class="flex justify-between items-center mb-3">
          <div class="font-semibold">{{ $m->name }}</div>
          <div class="space-x-2">
            <a class="text-blue-600 hover:underline" href="{{ route('admin.menus.edit',$m) }}">Edit</a>
            <form action="{{ route('admin.menus.destroy',$m) }}" method="post" class="inline" onsubmit="return confirm('Delete menu?')">
              @csrf @method('delete')
              <button class="text-red-600">Delete</button>
            </form>
          </div>
        </div>
        <ul class="text-sm list-disc pl-6">
          @foreach($m->items as $i)
            <li>{{ $i->title }} → <span class="text-gray-500">{{ $i->href }}</span></li>
          @endforeach
        </ul>
      </div>
    @endforeach
  </div>

  <div class="mt-4">{{ $menus->links() }}</div>
@endsection
