<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private const SORTS = ['name', 'price', 'stock'];

    private function products(): array
    {
        return [
            ['id' => 1, 'code' => 'EL-01', 'name' => 'Смартфон Redmi Note 13', 'category' => 'Электроника',
             'sku' => 'RDM-N13-128', 'price' => 21990.00, 'stock' => 15, 'is_active' => true],
            ['id' => 2, 'code' => 'BT-01', 'name' => 'Чайник электрический Polaris', 'category' => 'Бытовая техника',
             'sku' => 'PWK-1725', 'price' => 2490.50, 'stock' => 40, 'is_active' => true],
            ['id' => 3, 'code' => 'EL-02', 'name' => 'Наушники беспроводные JBL Tune 520', 'category' => 'Электроника',
             'sku' => 'JBL-T520-BLK', 'price' => 4990.00, 'stock' => 0, 'is_active' => false],
            ['id' => 4, 'code' => 'KN-01', 'name' => 'Книга «Мастер и Маргарита»', 'category' => 'Книги',
             'sku' => 'BK-978517090', 'price' => 649.00, 'stock' => 120, 'is_active' => true],
            ['id' => 5, 'code' => 'BT-02', 'name' => 'Робот-пылесос Xiaomi S10', 'category' => 'Бытовая техника',
             'sku' => 'XM-RVC-S10', 'price' => 18990.00, 'stock' => 7, 'is_active' => true],
            ['id' => 6, 'code' => 'EL-03', 'name' => 'Умные часы Amazfit Bip 5', 'category' => 'Электроника',
             'sku' => 'AMZ-BIP5-GRY', 'price' => 7490.00, 'stock' => 3, 'is_active' => true],
        ];
    }

    public function index(Request $request)
    {
        $products = collect($this->products());

        $search = $request->query('q');
        if ($search) {
            $products = $products->filter(fn ($p) => mb_stripos($p['name'], $search) !== false);
        }

        $sort = $request->query('sort', 'name');
        if (in_array($sort, self::SORTS)) {
            $products = $products->sortBy($sort);
        }

        return view('catalog.index', [
            'title'    => 'Каталог товаров',
            'products' => $products,
            'search'   => $search,
            'sort'     => $sort,
        ]);
    }

    public function show(int $id)
    {
        $product = collect($this->products())->firstWhere('id', $id);
        abort_if(! $product, 404);

        return view('catalog.show', ['title' => $product['name'], 'product' => $product]);
    }

    public function byCode(string $code)
    {
        $product = collect($this->products())->firstWhere('code', $code);
        abort_if(! $product, 404);

        return view('catalog.show', ['title' => $product['name'], 'product' => $product]);
    }

    public function byCategory(?string $category = null)
    {
        $products = collect($this->products());

        if (! $category) {
            return view('catalog.categories', [
                'title'      => 'Категории',
                'categories' => $products->pluck('category')->unique()->sort()->values(),
            ]);
        }

        $products = $products->where('category', $category);
        abort_if($products->isEmpty(), 404);

        return view('catalog.index', [
            'title'    => "Категория: {$category}",
            'products' => $products,
            'search'   => null,
            'sort'     => 'name',
        ]);
    }

    public function stats()
    {
        $products = collect($this->products());

        return view('catalog.stats', [
            'title' => 'Статистика каталога',
            'count' => $products->count(),
            'avg'   => $products->avg('price'),
            'min'   => $products->min('price'),
            'max'   => $products->max('price'),
            'stock' => $products->sum('stock'),
        ]);
    }
}
