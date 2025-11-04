<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — {{ $title ?? config('app.name') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">
  <div class="flex">
    <aside class="w-64 min-h-screen border-r bg-white">
      <div class="px-4 py-4 font-bold">{{ config('app.name') }}</div>
      <nav class="px-2 space-y-1">
        <a class="block px-3 py-2 rounded hover:bg-gray-100" href="{{ route('admin.pages.index') }}">Pages</a>
        <a class="block px-3 py-2 rounded hover:bg-gray-100" href="{{ route('admin.posts.index') }}">Posts</a>
        <a class="block px-3 py-2 rounded hover:bg-gray-100" href="{{ route('admin.menus.index') }}">Menus</a>
        <a class="block px-3 py-2 rounded hover:bg-gray-100" href="{{ route('admin.settings.index') }}">Settings</a>
      </nav>
    </aside>
    <main class="flex-1">
      <header class="border-b bg-white">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
          <div class="font-semibold">@yield('header','Dashboard')</div>
          <div class="text-sm">
            <a href="{{ url('/') }}" class="hover:underline">View site</a>
          </div>
        </div>
      </header>
      <div class="max-w-6xl mx-auto px-6 py-6">
        @if (session('ok'))
          <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-800">{{ session('ok') }}</div>
        @endif
        @yield('content')
      </div>
    </main>
  </div>
</body>
</html>
