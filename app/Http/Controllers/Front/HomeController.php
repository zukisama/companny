<?php

namespace App\Http\Controllers\Front;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Layanan;

class HomeController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value','key');
        $home     = DB::table('pages')->where('slug','home')->first();
        $services = DB::table('services')->where('is_active',1)->orderBy('order')->limit(4)->get();
        $clients  = DB::table('clients')->orderBy('order')->get();
        $posts    = DB::table('posts')->orderByDesc('published_at')->limit(3)->get();

        $layanans = Layanan::all();
       //eturn view('front.home', compact('setting','home','services','clients','posts'));
       return view('front.home', compact('layanans'));

    }


}

