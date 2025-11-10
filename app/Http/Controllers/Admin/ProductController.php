<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Filters\ProductFilter;
use App\Http\Requests\Product\FilterRequest;
use App\Http\Requests\Product\StoreRequest;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Policies\Admin\ProductPolicy;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Inertia\Inertia;

// #[UsePolicy(ProductPolicy::class)]
class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->middleware('auth');
        $this->service = $service;
    }

    public function index(FilterRequest $request)
    {
        // if ($request->user()->cannot('viewAny', Product::class)) {
        //     abort(403, "У вас нет прав для просмотра страницы");
        // }
        $data = $request->validated();

        $filter = app()->make(ProductFilter::class, ['queryParams' => array_filter($data)]);

        // dd(Product::filter($filter)->paginate(20));

        return Inertia::render('Admin/product/Index', [
            'products'      => Product::filter($filter)->paginate(20),
            'filters'       => $data,
        ]);
    }
    public function create()
    {
        return Inertia::render('Admin/product/Create', [
            'categories'    => Category::all(['id', 'name']),
            'tags'          => Tag::all(['id', 'name']),
        ]);
    }
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $this->service->store($data);

        return redirect()->route('admin.product.list');
    }
    public function edit(Product $product)
    {
        // dd($product);
        $product->tags;
        return Inertia::render('Admin/product/Edit', [
            'product'       => $product,
            'categories'    => Category::all(['id', 'name']),
            'tags'          => Tag::all(['id', 'name']),
        ]);
    }
    public function update(UpdateRequest $request, Product $product)
    {
        $data = $request->validated();

        $this->service->update($product, $data);

        return redirect()->route('admin.product.list');
    }
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.product.list');
    }
}
