<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProductApiRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Support\ApiFormat;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'sort'     => ['sometimes', 'in:name,-name,price,-price,stock,-stock'],
            'per_page' => ['sometimes', 'integer', 'between:1,50'],
        ], [
            'sort.in'          => 'Сортировка возможна только по полям: name, price, stock (с «-» по убыванию).',
            'per_page.integer' => 'per_page должно быть целым числом.',
            'per_page.between' => 'per_page должно быть от :min до :max.',
        ]);

        $query = Product::with(['category', 'tags']);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->query('q') . '%');
        }

        $sort = $request->query('sort');
        $sort ? $query->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')
              : $query->latest()->orderByDesc('id');

        $products = $query->paginate($request->integer('per_page', 3));

        return ApiFormat::success(ProductResource::collection($products), 200, $products);
    }

    public function store(ProductApiRequest $request)
    {
        $product = Product::create($request->safe()->except('tags'));
        $product->tags()->sync($request->validated('tags', []));
        $product->load(['category', 'tags']);

        return ApiFormat::success(new ProductResource($product), 201)
            ->header('Location', route('api.products.show', $product));
    }

    public function show(Product $product)
    {
        return ApiFormat::success(new ProductResource($product->load(['category', 'tags'])));
    }

    public function update(ProductApiRequest $request, Product $product)
    {
        $product->update($request->safe()->except('tags'));

        if ($request->has('tags')) {
            $product->tags()->sync($request->validated('tags', []));
        }

        return ApiFormat::success(new ProductResource($product->load(['category', 'tags'])));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->noContent();
    }
}
