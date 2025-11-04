<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(12);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'seo.meta_title' => 'nullable|string|max:255',
            'seo.meta_desc' => 'nullable|string|max:255',
        ]);

        if (empty($data['slug'])) $data['slug'] = Str::slug($data['title']);

        $page = Page::create($data);
        return redirect()->route('admin.pages.edit', $page)->with('ok','Page created');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,'.$page->id,
            'content' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'seo.meta_title' => 'nullable|string|max:255',
            'seo.meta_desc' => 'nullable|string|max:255',
        ]);

        $page->update($data);
        return back()->with('ok','Saved');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return back()->with('ok','Deleted');
    }
}
