<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $products = auth()->user()->wishlist()
            ->orderByDesc('wishlists.created_at')
            ->paginate(12);

        return view('wishlist.index', compact('products'));
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();

        $exists = $user->wishlist()->wherePivot('product_id', $product->id)->exists();

        if ($exists) {
            $user->wishlist()->detach($product->id);
            $inWishlist = false;
        } else {
            $user->wishlist()->attach($product->id);
            $inWishlist = true;
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'in_wishlist' => $inWishlist,
            ]);
        }

        return back()->with('success', $inWishlist
            ? 'به علاقه‌مندی‌ها اضافه شد.'
            : 'از علاقه‌مندی‌ها حذف شد.');
    }
}