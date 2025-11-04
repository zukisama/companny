@extends('admin.layout')
@section('header','Pages')

@section('content')
  <div class="flex justify-between mb-4">
    <form method="get"></form>
    <a href="{{ route('admin.pages.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white">New Page</a>
  </div>

  <div class="bg-white border rounded overflow-hidden">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left px-4 py-2">Title</th>
          <th class="text-left px-4 py-2">Slug</th>
          <th class="text-left px-4 py-2">Status</th>
          <th class="text-left px-4 py-2 w-48">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pages as $p)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $p->title }}</td>
            <td class="px-4 py-2">{{ $p->slug }}</td>
            <td class="px-4 py-2">{{ $p->status }}</td>
            <td class="px-4 py-2">
              <a class="text-blue-600 hover:underline" href="{{ route('admin.pages.edit',$p) }}">Edit</a>
              <form action="{{ route('admin.pages.destroy',$p) }}" method="post" class="inline" onsubmit="return confirm('Delete?')">
                @csrf @method('delete')
                <button class="text-red-600 ml-2">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $pages->links() }}</div>
@endsection
