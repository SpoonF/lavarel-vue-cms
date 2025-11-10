<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {

        return Inertia::render('Admin/category/Index', [
            'categories' => Category::all(['id', 'name', 'parent_id', 'status'])
        ]);
    }
    public function create()
    {

        return Inertia::render('Admin/category/Create', [
            'categories' => Category::all(['id', 'name'])
        ]);
    }
    public function store()
    {
        $data = request()->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string|max:600',
            'image'         => '',
            'status'        => 'required|boolean',
            'parent_id'     => '',
        ]);

        Category::create($data);

        return redirect()->route('admin.category.list');
    }

    public function edit(Category $category)
    {
        return Inertia::render('Admin/category/Edit', [
            'category' => $category,
            'categories' => Category::all(['id', 'name'])
        ]);
    }
    public function update(Category $category)
    {
        $data = request()->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string|max:600',
            'image'         => '',
            'status'        => 'required|boolean',
            'parent_id'     => '',
        ]);

        if (empty($data['image'])) {
            unset($data['image']);
        }

        $category->update($data);

        return redirect()->route('admin.category.list');
    }
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.category.list');
    }
}
