<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'tags']);

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $query->latest()->orderByDesc('id');

        return view('products.index', [
            'title'      => 'Товары',
            'products'   => $query->paginate(3)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('products.form', [
            'title'      => 'Новый товар',
            'product'    => new Product(),
            'categories' => Category::orderBy('name')->get(),
            'tags'       => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->safe()->except('tags'));
        $product->tags()->sync($request->validated('tags', []));

        return redirect()->route('products.index')
            ->with('status', "Добавлено: {$product->name} (id {$product->id})");
    }

    public function edit(Product $product)
    {
        return view('products.form', [
            'title'      => 'Редактирование',
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
            'tags'       => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->safe()->except('tags'));
        $product->tags()->sync($request->validated('tags', []));

        return redirect()->route('products.index')->with('status', "Изменения сохранены: {$product->name}");
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('status', "Удалено: {$product->name}");
    }
}
