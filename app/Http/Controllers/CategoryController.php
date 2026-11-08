<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        // استفاده از همان منطق و ویوی لیست محصولات، اما فیلترشده روی این دسته
        $products = $category->products()
            ->where('is_active', true)
            ->latest()
            ->paginate(12);
            
        $categories = Category::where('is_active', true)->get();

        return view('products.index', compact('products', 'categories', 'category'));
    }
}