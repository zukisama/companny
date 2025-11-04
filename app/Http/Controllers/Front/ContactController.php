<?php

namespace App\Http\Controllers\Front;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value','key');
        return view('front.contact', compact('settings'));
    }
}
