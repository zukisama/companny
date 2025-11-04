{{-- resources/views/front/projects/index.blade.php --}}
@extends('layouts.app', ['title' => 'Proyek'])

@section('content')
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold">Proyek</h1>

            @if(($projects ?? collect())->count())
                <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($projects as $p)
                        <div class="rounded-2xl border bg-white p-5">
                            <div class="text-lg font-semibold">{{ $p->title }}</div>
                            @if(!empty($p->excerpt))
                                <p class="mt-2 text-slate-600">{{ $p->excerpt }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-4 text-slate-600">Belum ada data proyek.</p>
            @endif
        </div>
    </section>
@endsection
