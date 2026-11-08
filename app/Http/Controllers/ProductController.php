<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\PartnerService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request, PartnerService $partner)
    {
        $tab = $request->get('tab', 'internal');

        if (!in_array($tab, ['all', 'internal', 'partner'], true)) {
            $tab = 'internal';
        }

        $partnerTabEnabled = $partner->shouldShowProductsTab();

        if ($tab === 'partner' && !$partnerTabEnabled) {
            $tab = 'internal';
        }

        $sortBy = $request->get('sort', 'newest');
        $search = trim((string) $request->input('search', ''));
        $inStock = $request->filled('in_stock');

        $categoryParam = $request->input('category');
        $categoryString = is_scalar($categoryParam) ? trim((string) $categoryParam) : '';

        $internalCategoryId = ($categoryString !== '' && ctype_digit($categoryString))
            ? (int) $categoryString
            : null;

        $partnerCategorySlug = ($categoryString !== '' && !ctype_digit($categoryString))
            ? $categoryString
            : null;

        $query = Product::with('category')->where('is_active', true);

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($internalCategoryId) {
            $query->where('category_id', $internalCategoryId);
        } elseif ($partnerCategorySlug && $tab === 'all') {
            $query->whereRaw('1=0');
        }

        if ($inStock) {
            $query->where('stock', '>', 0);
        }

        $query->orderByRaw('stock > 0 DESC');

        switch ($sortBy) {
            case 'price_asc':
            case 'cheapest':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;
            case 'price_desc':
            case 'expensive':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $internalTotal = $products->total();

        $partnerSettings = $partner->settings();
        $partnerCategories = $partnerTabEnabled ? $partner->categoryOptions() : collect();
        $partnerTotal = $partnerTabEnabled ? $partner->countVisible($search, $partnerCategorySlug) : 0;

        $categories = Category::where('is_active', true)->get();

        return view('products.index', compact(
            'products',
            'categories',
            'sortBy',
            'tab',
            'partnerSettings',
            'partnerCategories',
            'partnerTabEnabled',
            'internalTotal',
            'partnerTotal'
        ));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'approvedReviews.user', 'variants'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function suggestions(Request $request)
    {
        $term = $request->get('q', '');

        if (strlen($term) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $products = Product::where('is_active', true)
            ->where('name', 'like', "%{$term}%")
            ->with('category')
            ->limit(6)
            ->get()
            ->map(function ($p) {
                return [
                    'type' => 'internal',
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'price' => $p->final_price,
                    'stock' => $p->stock,
                    'image' => $p->main_image_url,
                ];
            });

        return response()->json(['suggestions' => $products]);
    }
}