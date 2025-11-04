<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $siteName = $settings['site_name'] ?? config('app.name', 'Laravel');
        $pageTitle = ($title ?? null) ? $title.' — '.$siteName : $siteName;
        $metaDesc = $metaDescription ?? ($settings['meta_description'] ?? 'Company Profile');
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="icon" href="/favicon.ico">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">

{{-- NAVBAR --}}
<header class="sticky top-0 z-40 border-b bg-white/90 backdrop-blur">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2 font-semibold tracking-tight">
            <span class="inline-block">{{ $siteName }}</span>
        </a>

        <button id="nav-toggle" class="md:hidden inline-flex items-center justify-center p-2 rounded hover:bg-slate-100" aria-label="Toggle navigation">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <nav id="nav-menu" class="hidden md:block">
            @php
                use Illuminate\Support\Str;
                use Illuminate\Support\Facades\Route;

                $menuItems = ($menu ?? collect())->map(fn($it) => (object)['title'=>$it->title,'url'=>$it->url]);
                if ($menuItems->isEmpty()) {
                  $menuItems = collect([
                    (object)['title'=>'Home','url'=>'/'],
                    (object)['title'=>'Layanan','url'=>'/services'],
                    (object)['title'=>'Proyek','url'=>'/projects'],
                    (object)['title'=>'Kontak','url'=>'/contact'],
                  ]);
                }
            @endphp

            <ul class="md:flex md:gap-6">
                @foreach($menuItems as $it)
                    @php
                        $titleNorm = Str::lower(trim($it->title));
                        $rawUrl    = trim((string)$it->url);

                        // Map judul → route name (dengan fallback kalau route belum ada)
                        if (in_array($titleNorm, ['layanan','services'])) {
                          $href = Route::has('services.index') ? route('services.index') : url('/services');
                        } elseif (in_array($titleNorm, ['proyek','projects','project'])) {
                          $href = Route::has('projects.index') ? route('projects.index') : url('/projects');
                        } elseif (in_array($titleNorm, ['home','beranda'])) {
                          $href = Route::has('home') ? route('home') : url('/');
                        } else {
                          // Link lain (bisa internal atau eksternal)
                          $href = Str::startsWith($rawUrl, ['http://','https://']) ? $rawUrl : url($rawUrl);
                        }

                        // Active state (cocokkan path tanpa query)
                        $path   = ltrim(parse_url($href, PHP_URL_PATH) ?? '', '/');
                        $active = $path === '' ? request()->is('/') : request()->is($path) || request()->is($path.'/*');

                        // Buka tab baru kalau link eksternal
                        $isExternal = Str::startsWith($href, ['http://','https://']) && !Str::startsWith($href, config('app.url'));
                    @endphp

                    <li>
                        <a href="{{ $href }}"
                           @if($isExternal) target="_blank" rel="noopener" @endif
                           class="inline-block py-2 {{ $active ? 'text-indigo-700 font-semibold' : 'hover:text-indigo-600' }}">
                            {{ $it->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>


    </div>
</header>

{{-- KONTEN --}}
<main class="flex-1">
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="border-t bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-sm text-slate-600 grid gap-4 md:grid-cols-2">
        <div>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</div>
        <div class="md:text-right space-x-4">
            @if(!empty($settings['whatsapp'])) <a class="hover:text-indigo-600" href="{{ $settings['whatsapp'] }}">WhatsApp</a>@endif
            @if(!empty($settings['instagram'])) <a class="hover:text-indigo-600" href="{{ $settings['instagram'] }}">Instagram</a>@endif
            @if(!empty($settings['facebook'])) <a class="hover:text-indigo-600" href="{{ $settings['facebook'] }}">Facebook</a>@endif
        </div>
    </div>
</footer>

</body>
</html>
