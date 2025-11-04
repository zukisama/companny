<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('items')->latest()->paginate(12);
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $menu = Menu::create($data);
        return redirect()->route('admin.menus.edit', $menu)->with('ok','Menu created');
    }

    public function edit(Menu $menu)
    {
        $menu->load('items.children');
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $menu->update($data);
        return back()->with('ok','Saved');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return back()->with('ok','Deleted');
    }
}
