<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', [
            'title'      => 'Категории (БД)',
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();
        } catch (QueryException $e) {
            return redirect()->route('categories.index')->with('error',
                "Нельзя удалить категорию «{$category->name}»: в ней есть товары ({$category->products()->count()} шт.). "
                . 'Сначала удалите или перенесите товары.');
        }

        return redirect()->route('categories.index')->with('status', "Категория «{$category->name}» удалена.");
    }
}
