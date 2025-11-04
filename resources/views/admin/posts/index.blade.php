@extends('admin.layout')
@section('header','Posts')

@section('content')
  <div class="flex justify-between mb-4">
    <form method="get"></form>
    <a href="{{ route('admin.posts.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white">New Post</a>
  </div>

  <div class="bg-white border rounded overflow-hidden">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left px-4 py-2">Title</th>
          <th class="text-left px-4 py-2">Author</th>
          <th class="text-left px-4 py-2">Status</th>
          <th class="text-left px-4 py-2 w-48">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($posts as $p)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $p->title }}</td>
            <td class="px-4 py-2">{{ $p->user->name ?? '-' }}</td>
            <td class="px-4 py-2">{{ $p->status }}</td>
            <td class="px-4 py-2">
              <a class="text-blue-600 hover:underline" href="{{ route('admin.posts.edit',$p) }}">Edit</a>
              <form action="{{ route('admin.posts.destroy',$p) }}" method="post" class="inline" onsubmit="return confirm('Delete?')">
                @csrf @method('delete')
                <button class="text-red-600 ml-2">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $posts->links() }}</div>
@endsection
