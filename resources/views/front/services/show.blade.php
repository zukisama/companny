@extends('layouts.app', ['title' => $service->title])

@section('content')
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="text-sm text-slate-500">
                <a class="hover:underline" href="{{ url('/') }}">Home</a> /
                <a class="hover:underline" href="{{ route('services.index') }}">Layanan</a> /
                <span class="text-slate-700">{{ $service->title }}</span>
            </nav>
        </div>
    </section>

    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid md:grid-cols-3 gap-8">
            <article class="md:col-span-2">
                @if($service->thumb)
                    <img class="rounded-2xl w-full shadow" src="{{ $service->thumb }}" alt="{{ $service->title }}">
                @endif
                <h1 class="mt-6 text-3xl font-bold">{{ $service->title }}</h1>
                @if($service->excerpt)<p class="mt-2 text-slate-600">{{ $service->excerpt }}</p>@endif
                <div class="prose prose-slate max-w-none mt-6">{!! $service->content !!}</div>
            </article>

            <aside>
                <div class="p-5 rounded-2xl border bg-slate-50">
                    <div class="font-semibold text-slate-700">Butuh penawaran?</div>
                    @php $wa = $settings['whatsapp'] ?? '#'; @endphp
                    <a href="{{ $wa }}?text={{ urlencode('Halo, saya tertarik: '.$service->title.'. Mohon info paket & harga.') }}"
                       class="mt-3 inline-flex items-center justify-center w-full px-4 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700">
                        Konsultasi via WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
