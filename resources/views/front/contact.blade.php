@extends('layouts.app', ['title' => 'Kontak'])

@section('content')
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold">Hubungi Kami</h1>
            <p class="mt-2 text-slate-600">Silakan kontak kami untuk konsultasi & penawaran.</p>

            <div class="mt-6 grid md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    @php
                        $wa  = $settings['whatsapp']  ?? '#';
                        $ig  = $settings['instagram'] ?? null;
                        $fb  = $settings['facebook']  ?? null;
                        $addr= $settings['address']   ?? '—';
                        $mail= $settings['email']     ?? '—';
                        $tel = $settings['phone']     ?? '—';
                    @endphp
                    <div><span class="font-semibold">Alamat:</span> <span class="text-slate-700">{{ $addr }}</span></div>
                    <div><span class="font-semibold">Email:</span> <span class="text-slate-700">{{ $mail }}</span></div>
                    <div><span class="font-semibold">Telepon:</span> <span class="text-slate-700">{{ $tel }}</span></div>
                    <div class="pt-2 space-x-4">
                        <a class="text-green-700 underline" href="{{ $wa }}">WhatsApp</a>
                        @if($ig)<a class="text-indigo-700 underline" href="{{ $ig }}">Instagram</a>@endif
                        @if($fb)<a class="text-indigo-700 underline" href="{{ $fb }}">Facebook</a>@endif
                    </div>
                </div>

                {{-- placeholder form (nanti bisa dibuat submit ke DB/email) --}}
                <form class="bg-white rounded-2xl border p-5">
                    <div class="grid gap-4">
                        <input type="text" class="border rounded-lg px-3 py-2" placeholder="Nama">
                        <input type="email" class="border rounded-lg px-3 py-2" placeholder="Email">
                        <input type="text" class="border rounded-lg px-3 py-2" placeholder="Telepon">
                        <textarea rows="4" class="border rounded-lg px-3 py-2" placeholder="Pesan"></textarea>
                        <button type="button" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white">Kirim (demo)</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
