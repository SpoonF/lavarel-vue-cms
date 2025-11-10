<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Inertia\Inertia;

class TagController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/tag/Index', [
            'tags'  => Tag::all(['id', 'name'])
        ]);
    }
    public function create()
    {
        return Inertia::render('Admin/tag/Create', []);
    }
    public function store()
    {
        $data = request()->validate([
            'name'  => 'required|string|max:255'
        ]);

        Tag::create($data);

        return redirect()->route('admin.tag.list');
    }

    public function edit(Tag $tag)
    {
        return Inertia::render('Admin/tag/Edit', [
            'tag'   => $tag
        ]);
    }
    public function update(Tag $tag)
    {
        $data = request()->validate([
            'name'          => 'required|string|max:255'
        ]);

        $tag->update($data);

        return redirect()->route('admin.tag.list');
    }
    public function destroy(Tag $tag)
    {
        $tag->products()->detach();
        $tag->delete();

        return redirect()->route('admin.tag.list');
    }
}
