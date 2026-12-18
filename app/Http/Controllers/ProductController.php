<?php

namespace App\Http\Controllers;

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
    }

    public function store(Request $request)
    {
    }

    public function edit(Product $product)
    {
    }

    public function update(Request $request, Product $product)
    {
    }

    public function destroy(Product $product)
    {
    }
}
