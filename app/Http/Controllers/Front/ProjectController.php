<?php

namespace App\Http\Controllers\Front;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value','key');

        // Aman walau tabel projects belum dibuat
        try {
            $projects = DB::table('projects')->orderByDesc('id')->get();
        } catch (\Throwable $e) {
            $projects = collect();
        }

        return view('front.projects.index', compact('settings', 'projects'));
    }
}
