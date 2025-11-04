<?php

namespace App\Http\Controllers\Front;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value','key');
        $services = DB::table('services')
            ->where('is_active', 1)
            ->orderBy('order')->orderBy('id')
            ->get();

        return view('front.services.index', compact('settings','services'));
    }

    public function show(string $slug)
    {
        $settings = DB::table('settings')->pluck('value','key');

        $service = DB::table('services')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        abort_unless($service, 404);

        $others = DB::table('services')
            ->where('is_active', 1)
            ->where('slug', '<>', $slug)
            ->orderBy('order')
            ->limit(6)
            ->get();

        return view('front.services.show', compact('settings','service','others'));
    }
}
