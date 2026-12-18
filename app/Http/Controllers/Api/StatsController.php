<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ApiFormat;

class StatsController extends Controller
{
    public function __invoke()
    {
        $categories = Category::withCount('products')
            ->withAvg('products', 'price')
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'id'             => $category->id,
                'name'           => $category->name,
                'products_count' => $category->products_count,
                'avg_price'      => $category->products_avg_price === null
                    ? null : round((float) $category->products_avg_price, 2),
            ]);

        return ApiFormat::success([
            'aggregate'      => 'avg',
            'field'          => 'price',
            'products_count' => Product::count(),
            'avg_price'      => round((float) Product::avg('price'), 2),
            'by_category'    => $categories,
        ]);
    }
}
