@extends('layouts.app', ['title' => 'Layanan'])

@section('content')
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold">Layanan Kami</h1>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @forelse($services as $s)
                    @php $thumb = $s->thumb ?: '/images/placeholder-service.jpg'; @endphp
                    <a href="{{ route('services.show', $s->slug) }}"
                       class="group rounded-2xl border bg-white hover:shadow-lg transition overflow-hidden flex flex-col h-full">
                        <div class="aspect-[16/9] bg-cover bg-center" style="background-image:url('{{ $thumb }}')"></div>
                        <div class="p-5 flex flex-col flex-1">
                            <h2 class="text-lg font-semibold group-hover:text-cyan-700">{{ $s->title }}</h2>
                            @if($s->excerpt)
                                <p class="mt-2 text-slate-600" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                                    {{ $s->excerpt }}
                                </p>
                            @endif
                            <span class="mt-auto inline-block pt-3 text-cyan-700">Selengkapnya →</span>
                        </div>
                    </a>
                @empty
                    <p class="text-slate-600">Belum ada data layanan.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
