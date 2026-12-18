<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $query->latest()->orderByDesc('id');

        return view('products.index', [
            'title'    => 'Товары',
            'products' => $query->paginate(3)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('products.form', [
            'title'      => 'Новый товар',
            'product'    => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());

        return redirect()->route('products.index')
            ->with('status', "Добавлено: {$product->name} (id {$product->id})");
    }

    public function edit(Product $product)
    {
        return view('products.form', [
            'title'      => 'Редактирование',
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('products.index')->with('status', "Изменения сохранены: {$product->name}");
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('status', "Удалено: {$product->name}");
    }
}
