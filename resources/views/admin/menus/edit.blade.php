@extends('admin.layout')
@section('header','Edit Menu')

@section('content')
  <form method="post" action="{{ route('admin.menus.update',$menu) }}" class="mb-6 flex gap-2">
    @csrf @method('put')
    <input name="name" class="rounded border px-3 py-2" value="{{ old('name',$menu->name) }}">
    <button class="px-3 py-2 rounded bg-blue-600 text-white">Save</button>
  </form>

  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white border rounded p-4">
      <div class="font-semibold mb-2">Items</div>
      <ul class="space-y-2">
        @foreach($menu->items as $i)
          <li class="border rounded p-3">
            <div class="font-medium">{{ $i->title }}</div>
            <div class="text-sm text-gray-500">{{ $i->href }}</div>
            <form method="post" action="{{ route('admin.menu-items.update',$i) }}" class="mt-2 flex flex-wrap items-center gap-2">
              @csrf @method('put')
              <input name="title" value="{{ $i->title }}" class="rounded border px-2 py-1">
              <input name="url" value="{{ $i->url }}" class="rounded border px-2 py-1" placeholder="https:// or leave blank">
              <input name="sort_order" type="number" value="{{ $i->sort_order }}" class="w-24 rounded border px-2 py-1">
              <select name="target" class="rounded border px-2 py-1">
                <option value="_self" @selected($i->target=='_self')>Same tab</option>
                <option value="_blank" @selected($i->target=='_blank')>New tab</option>
              </select>
              <button class="px-3 py-1 rounded bg-blue-600 text-white">Update</button>
              <form action="{{ route('admin.menu-items.destroy',$i) }}" method="post"></form>
            </form>
            <form action="{{ route('admin.menu-items.destroy',$i) }}" method="post" onsubmit="return confirm('Delete item?')" class="mt-1">
              @csrf @method('delete')
              <button class="text-red-600 text-sm">Delete</button>
            </form>
          </li>
        @endforeach
      </ul>
    </div>
    <div class="bg-white border rounded p-4">
      <div class="font-semibold mb-2">Add Item</div>
      <form method="post" action="{{ route('admin.menu-items.store') }}" class="space-y-2">
        @csrf
        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
        <label class="block">
          <div class="text-sm">Title</div>
          <input name="title" class="w-full rounded border px-3 py-2" required>
        </label>
        <label class="block">
          <div class="text-sm">URL (opsional)</div>
          <input name="url" class="w-full rounded border px-3 py-2" placeholder="/about atau https://...">
        </label>
        <label class="block">
          <div class="text-sm">Sort Order</div>
          <input type="number" name="sort_order" value="0" class="w-full rounded border px-3 py-2">
        </label>
        <label class="block">
          <div class="text-sm">Target</div>
          <select name="target" class="w-full rounded border px-3 py-2">
            <option value="_self">Same tab</option>
            <option value="_blank">New tab</option>
          </select>
        </label>
        <button class="px-3 py-2 rounded bg-blue-600 text-white">Add</button>
      </form>
    </div>
  </div>
@endsection
