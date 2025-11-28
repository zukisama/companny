@extends('layouts.app', ['title' => $settings['site_title'] ?? 'Beranda'])

@section('content')
    {{-- HERO --}}
    @php
        $heroBg = $settings['hero_bg'] ?? '/images/hero.jpg';
        $heroTitle = $settings['hero_title'] ?? 'JASA INSTALASI JARINGAN';
        $heroSub = $settings['hero_subtitle'] ?? 'Mikrotik • LAN • WiFi • CCTV';
    @endphp
    <section class="relative">
        <div class="absolute inset-0">
            <div class="h-[420px] md:h-[520px] bg-cover bg-center" style="background-image:url('{{ $heroBg }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-cyan-900/70 via-cyan-800/60 to-cyan-700/50"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <h1 class="text-white text-4xl md:text-6xl font-extrabold leading-tight drop-shadow">
                {{ $heroTitle }}
            </h1>
            <p class="mt-3 text-cyan-50 text-lg md:text-xl">{{ $heroSub }}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ url('/contact') }}" class="px-5 py-2.5 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600">Hubungi Kami</a>
                <a href="{{ url('/services') }}" class="px-5 py-2.5 rounded-lg bg-white/10 border border-cyan-200 text-white hover:bg-white/20">Layanan</a>
            </div>
        </div>
    </section>

    {{-- HEADLINE RINGKAS --}}
    <section class="bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 text-center">
            <h2 class="text-2xl md:text-3xl font-bold">
                JASA INSTALASI <span class="text-cyan-700">JARINGAN LAN, WIFI & CCTV</span>
            </h2>
            <p class="mt-6 md:mt-8 lg:mt-12 text-slate-600">Pemasangan profesional, cepat, dan harga terjangkau — untuk kantor, rumah, hingga event.</p>
        </div>
    </section>

    {{-- SERVICES GRID (rapi & equal height) --}}
@php $svc = $services ?? collect(); @endphp
<section class="bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ✅ Gambar Tambahan di Atas Grid --}}
        <div class="mb-6">
            <img src="{{ asset('images/banner-layanan.jpg') }}"
                 alt="Banner Layanan"
                 class="w-full h-auto rounded-xl shadow-md object-cover max-h-80 mx-auto">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
            @forelse($svc as $s)
                @php $thumb = $s->thumb ?: '/images/placeholder-service.jpg'; @endphp

                <a href="{{ \Illuminate\Support\Facades\Route::has('services.show')
                    ? route('services.show', ['slug'=>$s->slug])
                    : url('/services/'.$s->slug) }}"
                   class="group rounded-2xl border bg-white hover:shadow-lg transition overflow-hidden flex flex-col h-full">

                    {{-- Gambar utama dari DB --}}
                    <div class="aspect-[16/9] w-full bg-cover bg-center" style="background-image:url('{{ $thumb }}')"></div>

                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="text-base font-semibold group-hover:text-cyan-700">{{ $s->title }}</h3>

                        @if(!empty($s->excerpt))
                            <p class="mt-2 text-slate-600"
                               style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                                {{ $s->excerpt }}
                            </p>
                        @endif

                        <span class="mt-auto inline-block pt-3 text-cyan-700">Selengkapnya →</span>
                    </div>
                </a>
            @empty
                @foreach($layanans as $layanan)
                <div class="col-md-3 mb-4">
                    <div class="card">
                    @if($layanan->gambar)
                        <img src="{{ asset('storage/'.$layanan->gambar) }}" class="card-img-top" alt="{{ $layanan->judul }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $layanan->judul }}</h5>
                        <p class="card-text">{{ $layanan->deskripsi }}</p>
                        <a href="{{ $layanan->link ?? '#' }}" class="btn btn-primary">Lihat</a>
                    </div>
                    </div>
                </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>



    {{-- ABOUT --}}
    <section class="relative">
        <div class="absolute inset-0 bg-gradient-to-b from-white to-slate-100"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h3 class="text-2xl font-bold">{{ $settings['about_title'] ?? 'Tentang Kami' }}</h3>
                <div class="mt-3 text-slate-700">
                    {!! nl2br(e($settings['about_content'] ?? 'Kami perusahaan jasa IT berpengalaman di instalasi LAN, WiFi, CCTV & maintenance.')) !!}
                </div>
                <ul class="mt-4 list-disc pl-5 text-slate-700 space-y-1">
                    <li>Garansi jasa</li>
                    <li>Pengerjaan sesuai kebutuhan</li>
                    <li>Teknisi berpengalaman</li>
                </ul>
                <div class="mt-6">
                    <a href="{{ url('/contact') }}" class="inline-block px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Minta Penawaran</a>
                </div>
            </div>
            <div class="rounded-2xl h-72 md:h-80 bg-[url('/images/about.jpg')] bg-cover bg-center shadow-inner"></div>
        </div>
    </section>

    {{-- CLIENT LOGOS --}}
    @php $cls = $clients ?? collect(); @endphp
    <section class="py-10 bg-white border-y">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h4 class="text-center text-2xl font-bold">Dipercaya oleh</h4>
            <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-6 items-center">
                @forelse($cls as $c)
                    <div class="flex items-center justify-center p-4 bg-slate-50 rounded-xl border">
                        @if(!empty($c->logo))
                            <img src="{{ $c->logo }}" alt="{{ $c->name }}" class="max-h-10 opacity-80 hover:opacity-100 transition">
                        @else
                            <span class="text-slate-500">{{ $c->name }}</span>
                        @endif
                    </div>
                @empty
                    <div class="col-span-4 text-center text-slate-500">Belum ada logo klien.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- BLOG PREVIEW --}}
    @php $pst = $posts ?? collect(); @endphp
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <h4 class="text-2xl font-bold">Artikel Terbaru</h4>
                <a href="{{ url('/blog') }}" class="text-sm text-cyan-700 hover:underline">Lihat semua</a>
            </div>

            @if($pst->count())
                <div class="mt-6 grid md:grid-cols-3 gap-6">
                    @foreach($pst as $p)
                        <a href="{{ url('/blog/'.$p->slug) }}" class="block p-5 rounded-2xl border bg-white hover:shadow transition">
                            <div class="text-sm text-slate-500">
                                {{ optional(\Illuminate\Support\Carbon::parse($p->published_at))->translatedFormat('d M Y') }}
                            </div>
                            <div class="mt-1 text-lg font-semibold hover:text-indigo-600">{{ $p->title }}</div>
                            @if(!empty($p->excerpt))
                                <p class="mt-2 text-slate-600">{{ \Illuminate\Support\Str::limit($p->excerpt, 120) }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <p class="mt-4 text-slate-600">Belum ada postingan.</p>
            @endif
        </div>
    </section>

    {{-- CTA STRIP --}}
    <section class="py-10 bg-gradient-to-r from-indigo-600 to-cyan-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h3 class="text-white text-2xl font-bold">Siap tingkatkan kualitas jaringan Anda?</h3>
            <p class="text-indigo-50 mt-1">Kami bantu survei & estimasi gratis.</p>
            @php $wa = $settings['whatsapp'] ?? '#'; @endphp
            <a href="{{ $wa }}?text={{ urlencode('Halo, saya ingin konsultasi instalasi jaringan.') }}"
               class="inline-block mt-4 px-6 py-3 rounded-lg bg-white text-indigo-700 hover:bg-indigo-50">
                Konsultasi via WhatsApp
            </a>
        </div>
    </section>
@endsection
