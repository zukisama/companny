<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{MenuItem,Menu,Page};
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'parent_id' => 'nullable|exists:menu_items,id',
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'page_id' => 'nullable|exists:pages,id',
            'sort_order' => 'nullable|integer',
            'target' => 'nullable|in:_self,_blank',
        ]);

        MenuItem::create($data);
        return back()->with('ok','Item added');
    }

    public function update(Request $request, MenuItem $menu_item)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'page_id' => 'nullable|exists:pages,id',
            'parent_id' => 'nullable|exists:menu_items,id',
            'sort_order' => 'nullable|integer',
            'target' => 'nullable|in:_self,_blank',
        ]);
        $menu_item->update($data);
        return back()->with('ok','Saved');
    }

    public function destroy(MenuItem $menu_item)
    {
        $menu_item->delete();
        return back()->with('ok','Deleted');
    }
}
